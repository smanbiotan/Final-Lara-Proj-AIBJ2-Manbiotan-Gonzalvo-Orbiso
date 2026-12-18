<?php

namespace App\Services;

use App\Models\Appointment;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

class GeminiAppointmentParserService
{
    private const URGENT_KEYWORDS = [
        'chest pain',
        'difficulty breathing',
        'shortness of breath',
        'cant breathe',
        "can't breathe",
        'severe pain',
        'high fever',
        'bleeding',
        'fainting',
        'unconscious',
        'seizure',
        'emergency',
        'urgent',
        'stroke',
        'allergic reaction',
        'swelling throat',
        'palpitation',
        'blurred vision',
    ];

    public function parse(string $prompt, Collection $doctors): array
    {
        $apiKey = trim((string) config('services.gemini.api_key'));
        $primaryModel = trim((string) config('services.gemini.model', 'gemini-3.5-flash-lite'));

        if ($apiKey !== '') {
            $modelsToTry = array_values(array_unique([$primaryModel, 'gemini-2.5-flash']));

            foreach ($modelsToTry as $model) {
                $parsed = $this->callGeminiApi($prompt, $doctors, $apiKey, $model);
                if ($parsed !== null) {
                    return $parsed;
                }
            }
        }

        return $this->parseWithFallback($prompt, $doctors);
    }

    private function callGeminiApi(string $prompt, Collection $doctors, string $apiKey, string $model): ?array
    {
        $today = Carbon::today();
        $doctorList = $doctors->map(fn ($d) => "- {$d->display_name} (Specialty: {$d->specialty})")->implode("\n");

        $systemInstruction = <<<PROMPT
You are a clinic appointment scheduling parser for an outpatient clinic in the Philippines.
Today's date is {$today->format('Y-m-d')} ({$today->format('l')}).
Available clinic doctors:
{$doctorList}

Extract the patient's appointment request and return ONLY a valid JSON object with these exact keys:
{
  "doctor_hint": "Exact doctor display name from the list above ONLY if the patient explicitly named a doctor (e.g., Dr. Santos, Dr. Reyes, Dr. Mendoza, Dr. Lim, Dr. Bautista); otherwise null",
  "specialty_hint": "Specialty name: General Medicine, Internal Medicine, or OB-GYN",
  "appointment_date": "YYYY-MM-DD (must be today or a future date; if omitted, pick tomorrow)",
  "appointment_time": "HH:MM in 24-hour format between 08:00 and 16:30 in 30-minute increments (e.g. 09:00, 14:30; if morning use 09:00, afternoon use 14:00, omitted use 09:00)",
  "reason_for_visit": "Concise clinical reason (max 180 chars)",
  "urgency": "high if symptoms suggest urgent care (chest pain, breathing difficulty, high fever, severe pain, bleeding, fainting, urgent/emergency), otherwise normal",
  "assistant_summary": "One short friendly confirmation sentence summarizing what you understood"
}
PROMPT;

        try {
            $url = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key=" . urlencode($apiKey);

            $response = Http::timeout(12)
                ->acceptJson()
                ->post($url, [
                    'contents' => [
                        [
                            'role' => 'user',
                            'parts' => [
                                ['text' => $systemInstruction . "\n\nPatient message: \"{$prompt}\""],
                            ],
                        ],
                    ],
                    'generationConfig' => [
                        'temperature' => 0.1,
                        'responseMimeType' => 'application/json',
                    ],
                ]);

            if (! $response->successful()) {
                Log::warning('Gemini API returned non-200 status', [
                    'model' => $model,
                    'status' => $response->status(),
                ]);

                return null;
            }

            $rawText = data_get($response->json(), 'candidates.0.content.parts.0.text');
            if (! is_string($rawText) || trim($rawText) === '') {
                return null;
            }

            $cleaned = preg_replace('/^```(?:json)?\s*|\s*```$/m', '', trim($rawText));
            $data = json_decode((string) $cleaned, true);
            if (! is_array($data)) {
                return null;
            }

            return $this->normalizeParsedData($data, $prompt, "gemini ({$model})");
        } catch (Throwable $e) {
            Log::warning('Gemini API call failed; falling back to local parser', [
                'model' => $model,
                'error' => $e->getMessage(),
            ]);

            return null;
        }
    }

    public function parseWithFallback(string $prompt, Collection $doctors): array
    {
        $lower = Str::lower($prompt);

        $doctorHint = $this->matchExplicitDoctor($lower, $doctors);
        $specialtyHint = $this->inferSpecialty($lower);
        $date = $this->extractDate($lower);
        $time = $this->extractTime($lower);
        $urgency = $this->detectUrgency($lower);
        $reason = $this->extractReason($prompt);

        return $this->normalizeParsedData([
            'doctor_hint' => $doctorHint,
            'specialty_hint' => $specialtyHint,
            'appointment_date' => $date,
            'appointment_time' => $time,
            'reason_for_visit' => $reason,
            'urgency' => $urgency,
            'assistant_summary' => "Parsed your request for {$date} at " . Carbon::parse($time)->format('g:i A') . '.',
        ], $prompt, 'local_fallback');
    }

    public function detectUrgency(string $text): string
    {
        $lower = Str::lower($text);
        foreach (self::URGENT_KEYWORDS as $keyword) {
            if (Str::contains($lower, $keyword)) {
                return Appointment::URGENCY_HIGH;
            }
        }

        return Appointment::URGENCY_NORMAL;
    }

    private function matchExplicitDoctor(string $lower, Collection $doctors): ?string
    {
        foreach ($doctors as $doc) {
            $fullNameLower = Str::lower($doc->name);
            $nameWithoutTitle = Str::lower(preg_replace('/^dr\.?\s+/i', '', trim($doc->name)));
            $parts = preg_split('/\s+/', trim($doc->name));
            $lastName = Str::lower((string) end($parts));

            if (
                Str::contains($lower, $fullNameLower) ||
                ($nameWithoutTitle !== '' && Str::contains($lower, $nameWithoutTitle)) ||
                (strlen($lastName) >= 3 && preg_match('/\b(?:dr\.?\s+|doctor\s+)?' . preg_quote($lastName, '/') . '\b/i', $lower))
            ) {
                return $doc->display_name;
            }
        }

        return null;
    }

    private function inferSpecialty(string $lower): string
    {
        // 1. Explicit specialty phrases take highest priority
        $explicitRules = [
            'General Medicine' => [
                'general medicine',
                'general checkup',
                'general check-up',
                'general consultation',
                'general doctor',
                'general practitioner',
                'annual physical',
                'physical exam',
            ],
            'Internal Medicine' => [
                'internal medicine',
                'internist',
                'internal doctor',
                'blood pressure check',
                'blood pressure',
                'hypertension',
                'diabetes',
                'blood sugar',
                'cholesterol',
                'metabolic',
            ],
            'OB-GYN' => [
                'ob-gyn',
                'obgyn',
                'ob gyn',
                'obstetric',
                'gynecolog',
            ],
        ];

        foreach ($explicitRules as $specialty => $phrases) {
            foreach ($phrases as $phrase) {
                if (Str::contains($lower, $phrase)) {
                    return $specialty;
                }
            }
        }

        // 2. Symptom / visit-type inference
        $symptomRules = [
            'OB-GYN' => ['pregnant', 'pregnancy', 'prenatal', 'postnatal', 'maternity', 'ultrasound', 'menstrual', 'pcos', 'pap smear', 'gyne'],
            'Internal Medicine' => ['internist', 'blood pressure', 'hypertension', 'diabetes', 'blood sugar', 'cholesterol', 'thyroid', 'palpitation', 'cardiac', 'kidney', 'liver'],
            'General Medicine' => ['checkup', 'check-up', 'fever', 'cough', 'cold', 'flu', 'lab review', 'headache', 'allergy', 'migraine', 'clearance', 'wellness', 'primary care'],
        ];

        foreach ($symptomRules as $specialty => $keywords) {
            foreach ($keywords as $kw) {
                if (Str::contains($lower, $kw)) {
                    return $specialty;
                }
            }
        }

        return 'General Medicine';
    }

    private function extractDate(string $lower): string
    {
        $today = Carbon::today();

        if (preg_match('/\b(20\d{2}-\d{2}-\d{2})\b/', $lower, $m)) {
            try {
                $parsed = Carbon::parse($m[1]);
                if ($parsed->gte($today)) {
                    return $parsed->toDateString();
                }
            } catch (Throwable) {
            }
        }

        if (preg_match('/\b(jan(?:uary)?|feb(?:ruary)?|mar(?:ch)?|apr(?:il)?|may|jun(?:e)?|jul(?:y)?|aug(?:ust)?|sep(?:t(?:ember)?)?|oct(?:ober)?|nov(?:ember)?|dec(?:ember)?)\s+(\d{1,2})(?:st|nd|rd|th)?\b/i', $lower, $m)) {
            try {
                $candidate = Carbon::parse("{$m[1]} {$m[2]} {$today->year}");
                if ($candidate->lt($today)) {
                    $candidate->addYear();
                }

                return $candidate->toDateString();
            } catch (Throwable) {
            }
        }

        if (Str::contains($lower, 'day after tomorrow')) {
            return $today->copy()->addDays(2)->toDateString();
        }
        if (Str::contains($lower, 'tomorrow')) {
            return $today->copy()->addDay()->toDateString();
        }
        if (Str::contains($lower, 'today')) {
            return $today->toDateString();
        }

        $days = ['sunday', 'monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday'];
        foreach ($days as $day) {
            if (Str::contains($lower, $day)) {
                return Carbon::parse("next {$day}")->toDateString();
            }
        }

        $next = $today->copy()->addDay();
        if ($next->isSunday()) {
            $next->addDay();
        }

        return $next->toDateString();
    }

    private function extractTime(string $lower): string
    {
        if (preg_match('/\b(1[0-2]|0?[1-9])(?::([0-5]\d))?\s*(am|pm)\b/i', $lower, $m)) {
            $hour = (int) $m[1];
            $minute = isset($m[2]) && $m[2] !== '' ? (int) $m[2] : 0;
            $meridiem = Str::lower($m[3]);

            if ($meridiem === 'pm' && $hour !== 12) {
                $hour += 12;
            } elseif ($meridiem === 'am' && $hour === 12) {
                $hour = 0;
            }

            $minute = $minute >= 30 ? 30 : 0;

            return sprintf('%02d:%02d', $hour, $minute);
        }

        if (preg_match('/\b([01]?\d|2[0-3]):([0-5]\d)\b/', $lower, $m)) {
            $hour = (int) $m[1];
            $minute = ((int) $m[2]) >= 30 ? 30 : 0;

            return sprintf('%02d:%02d', $hour, $minute);
        }

        if (Str::contains($lower, 'afternoon')) {
            return '14:00';
        }
        if (Str::contains($lower, 'noon') || Str::contains($lower, 'lunch')) {
            return '13:00';
        }

        return '09:00';
    }

    private function extractReason(string $prompt): string
    {
        $trimmed = trim(preg_replace('/\s+/', ' ', $prompt));

        if (preg_match('/\b(?:for|about|because of|due to|regarding)\s+(.+)$/i', $trimmed, $m)) {
            $candidate = trim($m[1], " .!?,");
            if (strlen($candidate) >= 4) {
                return Str::limit(ucfirst($candidate), 180, '');
            }
        }

        return Str::limit($trimmed, 180, '');
    }

    private function normalizeParsedData(array $data, string $prompt, string $source): array
    {
        $today = Carbon::today();
        $date = $data['appointment_date'] ?? $today->copy()->addDay()->toDateString();
        try {
            $dateCarbon = Carbon::parse($date);
            if ($dateCarbon->lt($today)) {
                $dateCarbon = $today->copy()->addDay();
            }
            $date = $dateCarbon->toDateString();
        } catch (Throwable) {
            $date = $today->copy()->addDay()->toDateString();
        }

        $time = trim((string) ($data['appointment_time'] ?? '09:00'));
        if (! preg_match('/^([01]\d|2[0-3]):([0-5]\d)$/', $time)) {
            $time = '09:00';
        }

        $urgency = ($data['urgency'] ?? 'normal') === Appointment::URGENCY_HIGH
            ? Appointment::URGENCY_HIGH
            : $this->detectUrgency($prompt);

        $reason = trim((string) ($data['reason_for_visit'] ?? ''));
        if ($reason === '') {
            $reason = Str::limit(trim($prompt), 180, '');
        }

        return [
            'doctor_hint' => ! empty($data['doctor_hint']) ? (string) $data['doctor_hint'] : null,
            'specialty_hint' => ! empty($data['specialty_hint']) ? (string) $data['specialty_hint'] : null,
            'appointment_date' => $date,
            'appointment_time' => $time,
            'reason_for_visit' => Str::limit($reason, 250, ''),
            'urgency' => $urgency,
            'assistant_summary' => (string) ($data['assistant_summary'] ?? 'Your request was parsed by the Clinic AI Assistant.'),
            'parser_source' => $source,
        ];
    }
}
