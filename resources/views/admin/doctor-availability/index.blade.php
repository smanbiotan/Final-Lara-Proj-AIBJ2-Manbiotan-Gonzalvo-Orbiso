@extends('layouts.app')

@section('title', 'Doctor Availability Management — Admin Console')
@section('page-header', true)
@section('page-title', 'Doctor Availability & Duty Schedules')
@section('page-subtitle', 'Configure weekly working hours, slot durations, and specific leave/unavailability blocks enforced across AI and manual bookings.')

@section('content')
    <div class="doctor-tabs" role="tablist" aria-label="Clinic doctors">
        @foreach($doctors as $doc)
            <a
                href="{{ route('admin.doctor-availability.index', ['doctor_id' => $doc->id]) }}"
                class="doctor-tab {{ $selectedDoctor && $selectedDoctor->id === $doc->id ? 'is-active' : '' }}"
            >
                <strong>{{ $doc->name }}</strong>
                <span>{{ $doc->specialty }} · {{ $doc->is_active ? 'Active' : 'Inactive' }}</span>
            </a>
        @endforeach
    </div>

    @if($selectedDoctor)
        @php($schedulesByDay = $selectedDoctor->schedules->keyBy('day_of_week'))

        <div class="availability-admin-grid">
            <section class="panel">
                <div class="panel-header">
                    <div>
                        <h2 class="panel-title">Weekly Duty Hours — {{ $selectedDoctor->name }}</h2>
                        <p class="panel-subtitle">{{ $selectedDoctor->specialty }} · {{ $selectedDoctor->bio }}</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('admin.doctor-availability.schedule', $selectedDoctor) }}" class="stack-form">
                    @csrf
                    @method('PUT')

                    <div class="form-grid-2">
                        <div class="form-group">
                            <label for="slotDuration" class="form-label">Appointment Slot Duration</label>
                            <select id="slotDuration" name="slot_duration_minutes" class="form-control">
                                @foreach([15, 20, 30, 45, 60] as $mins)
                                    <option value="{{ $mins }}" @selected((int) $selectedDoctor->slot_duration_minutes === $mins)>
                                        {{ $mins }} minutes per slot
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group" style="justify-content: center;">
                            <label class="checkbox-label" style="margin-top: 1.55rem;">
                                <input type="checkbox" name="is_active" value="1" @checked($selectedDoctor->is_active)>
                                <span><strong>Accepting Appointments</strong> (Active on clinic roster)</span>
                            </label>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Day of Week</th>
                                    <th>On Duty</th>
                                    <th>Start Time</th>
                                    <th>End Time</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($daysOfWeek as $dayNum => $dayName)
                                    @php($sched = $schedulesByDay->get($dayNum))
                                    <tr>
                                        <td><strong>{{ $dayName }}</strong></td>
                                        <td>
                                            <label class="checkbox-label">
                                                <input
                                                    type="checkbox"
                                                    name="days[{{ $dayNum }}][is_available]"
                                                    value="1"
                                                    @checked($sched ? $sched->is_available : ($dayNum >= 1 && $dayNum <= 5))
                                                >
                                                <span>Available</span>
                                            </label>
                                        </td>
                                        <td>
                                            <input
                                                type="time"
                                                name="days[{{ $dayNum }}][start_time]"
                                                value="{{ $sched ? $sched->start_input : '08:00' }}"
                                                required
                                                class="form-control form-control-sm"
                                            >
                                        </td>
                                        <td>
                                            <input
                                                type="time"
                                                name="days[{{ $dayNum }}][end_time]"
                                                value="{{ $sched ? $sched->end_input : '17:00' }}"
                                                required
                                                class="form-control form-control-sm"
                                            >
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <button type="submit" class="btn btn-primary">Save Weekly Schedule</button>
                </form>
            </section>

            <section class="panel">
                <div class="panel-header">
                    <div>
                        <h2 class="panel-title">Leave &amp; Unavailability Overrides</h2>
                        <p class="panel-subtitle">Block full days or specific hours (e.g., hospital rounds, conferences).</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('admin.doctor-availability.unavailability.store', $selectedDoctor) }}" class="stack-form">
                    @csrf

                    <div class="form-group">
                        <label for="unavailDate" class="form-label">Date to Block <span class="req">*</span></label>
                        <input id="unavailDate" type="date" name="unavailable_date" min="{{ now()->toDateString() }}" value="{{ now()->addDays(2)->toDateString() }}" required class="form-control">
                    </div>

                    <div class="form-group">
                        <label class="checkbox-label">
                            <input type="checkbox" name="full_day" value="1" id="fullDayToggle" data-toggle-block-hours>
                            <span><strong>Block Entire Day</strong> (leave unchecked to block specific hours)</span>
                        </label>
                    </div>

                    <div class="form-grid-2" id="blockHoursFields">
                        <div class="form-group">
                            <label for="blockStart" class="form-label">Block From</label>
                            <input id="blockStart" type="time" name="start_time" value="08:00" class="form-control">
                        </div>
                        <div class="form-group">
                            <label for="blockEnd" class="form-label">Block Until</label>
                            <input id="blockEnd" type="time" name="end_time" value="12:00" class="form-control">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="blockReason" class="form-label">Reason / Note</label>
                        <input id="blockReason" type="text" name="reason" maxlength="255" class="form-control" placeholder="e.g., Morning Hospital Rounds, Annual Leave">
                    </div>

                    <button type="submit" class="btn btn-teal btn-block">Add Unavailability Block</button>
                </form>

                <hr class="section-divider">

                <h3 class="sub-heading">Upcoming Blocked Dates</h3>
                @if($selectedDoctor->unavailabilities->isEmpty())
                    <p class="text-sm text-muted">No upcoming unavailability overrides for {{ $selectedDoctor->name }}.</p>
                @else
                    <div class="stack-list">
                        @foreach($selectedDoctor->unavailabilities as $block)
                            <div class="block-item">
                                <div>
                                    <strong>{{ $block->unavailable_date?->format('D, M d, Y') }}</strong>
                                    <div class="text-xs text-muted">{{ $block->formatted_window }} · {{ $block->reason }}</div>
                                </div>
                                <form method="POST" action="{{ route('admin.doctor-availability.unavailability.destroy', $block) }}" onsubmit="return confirm('Remove this unavailability block?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger-outline btn-sm">Remove</button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>
        </div>
    @endif
@endsection
