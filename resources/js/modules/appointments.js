/**
 * Member 3 (Anthony Josh Orbiso) — Appointment Management Vanilla JavaScript features:
 * 1. Real-time Date & Clinic Hours validation feedback on create/edit forms.
 * 2. Live Patient Preview card when choosing a patient from the dropdown.
 * 3. Instant date/status filter submission on the appointment index.
 */
export function initAppointmentFeatures() {
    const dateInput = document.getElementById('appointment_date');
    const timeInput = document.getElementById('appointment_time');
    const dateFeedback = document.getElementById('appointment-date-feedback');
    const timeFeedback = document.getElementById('appointment-time-feedback');
    const formMode = document.getElementById('appointment-form')?.dataset.mode || 'create';

    const validateDate = () => {
        if (!dateInput || !dateFeedback) {
            return;
        }
        const val = dateInput.value;
        if (!val) {
            dateFeedback.textContent = '';
            dateFeedback.className = 'form-feedback hidden';
            return;
        }

        const today = new Date();
        today.setHours(0, 0, 0, 0);
        const chosen = new Date(`${val}T00:00:00`);

        if (formMode === 'create' && chosen < today) {
            dateFeedback.textContent = 'Selected date is in the past. Please choose today or a future date.';
            dateFeedback.className = 'form-feedback feedback-error';
        } else if (chosen.getDay() === 0) {
            dateFeedback.textContent = 'Note: Selected date falls on a Sunday. Confirm provider availability.';
            dateFeedback.className = 'form-feedback feedback-warn';
        } else {
            dateFeedback.textContent = 'Date is valid for clinic scheduling.';
            dateFeedback.className = 'form-feedback feedback-valid';
        }
    };

    const validateTime = () => {
        if (!timeInput || !timeFeedback) {
            return;
        }
        const val = timeInput.value;
        if (!val) {
            timeFeedback.textContent = '';
            timeFeedback.className = 'form-feedback hidden';
            return;
        }

        const [hourStr, minStr] = val.split(':');
        const minutes = parseInt(hourStr, 10) * 60 + parseInt(minStr, 10);
        const openMinutes = 8 * 60;
        const closeMinutes = 17 * 60;

        if (minutes < openMinutes || minutes > closeMinutes) {
            timeFeedback.textContent = 'Advisory: Standard clinic hours are 8:00 AM to 5:00 PM.';
            timeFeedback.className = 'form-feedback feedback-warn';
        } else {
            timeFeedback.textContent = 'Within standard clinic hours (8:00 AM – 5:00 PM).';
            timeFeedback.className = 'form-feedback feedback-valid';
        }
    };

    dateInput?.addEventListener('change', validateDate);
    timeInput?.addEventListener('change', validateTime);
    if (dateInput?.value) validateDate();
    if (timeInput?.value) validateTime();

    const patientSelect = document.getElementById('patient_id');
    const previewCard = document.getElementById('selected-patient-preview');
    const previewCode = document.getElementById('preview-patient-code');
    const previewContact = document.getElementById('preview-patient-contact');
    const previewSexAge = document.getElementById('preview-patient-sex-age');

    const updatePatientPreview = () => {
        if (!patientSelect || !previewCard) {
            return;
        }
        const selectedOption = patientSelect.options[patientSelect.selectedIndex];
        if (!selectedOption || !selectedOption.value) {
            previewCard.classList.add('hidden');
            return;
        }
        previewCode.textContent = selectedOption.dataset.code || '—';
        previewContact.textContent = selectedOption.dataset.contact || '—';
        previewSexAge.textContent = selectedOption.dataset.meta || '—';
        previewCard.classList.remove('hidden');
    };

    patientSelect?.addEventListener('change', updatePatientPreview);
    updatePatientPreview();

    const filterForm = document.getElementById('appointment-filter-form');
    const statusFilter = document.getElementById('appointment-status-filter');
    const dateFilter = document.getElementById('appointment-date-filter');

    statusFilter?.addEventListener('change', () => filterForm?.submit());
    dateFilter?.addEventListener('change', () => filterForm?.submit());
}
