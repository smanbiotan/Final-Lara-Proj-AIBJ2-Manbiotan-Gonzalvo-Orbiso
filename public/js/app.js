document.addEventListener('DOMContentLoaded', function () {
    // 1. Mobile navigation toggle
    const navToggle = document.querySelector('[data-nav-toggle]');
    const navMenu = document.querySelector('[data-nav-menu]');
    if (navToggle && navMenu) {
        navToggle.addEventListener('click', function () {
            const expanded = navToggle.getAttribute('aria-expanded') === 'true';
            navToggle.setAttribute('aria-expanded', String(!expanded));
            navMenu.classList.toggle('is-open');
        });
    }

    // 2. Show / Hide Password toggle buttons
    document.querySelectorAll('[data-toggle-password]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const targetId = btn.getAttribute('data-toggle-password');
            const input = targetId ? document.getElementById(targetId) : null;
            if (!input) return;

            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            btn.setAttribute('aria-pressed', String(isHidden));
            btn.setAttribute('aria-label', isHidden ? 'Hide password' : 'Show password');

            const label = btn.querySelector('.password-toggle-text');
            if (label) label.textContent = isHidden ? 'Hide' : 'Show';

            const eyeOpen = btn.querySelector('.icon-eye');
            const eyeOff = btn.querySelector('.icon-eye-off');
            if (eyeOpen) eyeOpen.classList.toggle('hidden', isHidden);
            if (eyeOff) eyeOff.classList.toggle('hidden', !isHidden);
        });
    });

    // 3. Local demo login quick-fill buttons
    document.querySelectorAll('[data-fill-login]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const emailInput = document.getElementById('email');
            const passInput = document.getElementById('password');
            if (emailInput) emailInput.value = btn.getAttribute('data-email') || '';
            if (passInput) passInput.value = btn.getAttribute('data-password') || '';
        });
    });

    // 4. Patient AI prompt example pills
    const aiPrompt = document.getElementById('aiPrompt');
    document.querySelectorAll('[data-fill-prompt]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            if (aiPrompt) {
                aiPrompt.value = btn.getAttribute('data-fill-prompt') || '';
                aiPrompt.focus();
            }
        });
    });

    // 5. "Select Doctor to Book" buttons on Doctor Schedule cards
    document.querySelectorAll('[data-select-doctor]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const docId = btn.getAttribute('data-select-doctor');
            const docSelect = document.getElementById('manualDoctorId');
            if (docSelect && docId) {
                docSelect.value = docId;
                docSelect.dispatchEvent(new Event('change'));
            }
            const panel = document.getElementById('manualBookingPanel');
            if (panel) {
                panel.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });

    // 6. Suggested slot chips (when requested slot was unavailable)
    document.querySelectorAll('[data-apply-suggestion]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const docSelect = document.getElementById('manualDoctorId');
            const dateInput = document.getElementById('manualDate');
            const timeInput = document.getElementById('manualTime');
            const reasonInput = document.getElementById('manualReason');

            if (docSelect) docSelect.value = btn.getAttribute('data-doctor-id') || docSelect.value;
            if (dateInput) dateInput.value = btn.getAttribute('data-date') || dateInput.value;
            if (timeInput) timeInput.value = btn.getAttribute('data-time') || timeInput.value;
            if (reasonInput && !reasonInput.value && btn.getAttribute('data-reason')) {
                reasonInput.value = btn.getAttribute('data-reason');
            }

            if (docSelect) {
                docSelect.dispatchEvent(new Event('change'));
            }
            const panel = document.getElementById('manualBookingPanel');
            if (panel) panel.scrollIntoView({ behavior: 'smooth' });
        });
    });

    // 7. Live Doctor Availability Slot Preview on Patient Portal
    const doctorSelect = document.getElementById('manualDoctorId');
    const dateInput = document.getElementById('manualDate');
    const timeInput = document.getElementById('manualTime');
    const slotContainer = document.getElementById('slotPreviewContainer');
    let activeSlotController = null;

    function formatTime12h(hhmm) {
        if (!hhmm || !hhmm.includes(':')) return hhmm || '';
        const [hStr, mStr] = hhmm.split(':');
        const h = parseInt(hStr, 10);
        const suffix = h >= 12 ? 'PM' : 'AM';
        const hour12 = h % 12 === 0 ? 12 : h % 12;
        return `${hour12}:${mStr} ${suffix}`;
    }

    async function loadLiveSlots() {
        if (!doctorSelect || !dateInput || !slotContainer) return;
        const endpoint = doctorSelect.getAttribute('data-slots-endpoint');
        const doctorId = doctorSelect.value;
        const dateVal = dateInput.value;
        if (!endpoint || !doctorId || !dateVal) return;

        if (activeSlotController) {
            activeSlotController.abort();
        }
        activeSlotController = new AbortController();

        const previousSelectedTime = timeInput ? timeInput.value : '';
        slotContainer.innerHTML = '<span class="text-xs text-muted">Checking doctor availability...</span>';

        try {
            const url = `${endpoint}?doctor_id=${encodeURIComponent(doctorId)}&date=${encodeURIComponent(dateVal)}`;
            const res = await fetch(url, {
                headers: { 'Accept': 'application/json' },
                signal: activeSlotController.signal,
            });
            if (!res.ok) throw new Error('Failed to load slots');
            const data = await res.json();

            if (!data.is_working_day) {
                if (timeInput) timeInput.value = '';
                slotContainer.innerHTML = `<span class="text-xs" style="color:#be123c;font-weight:600;">${data.block_reason || 'Doctor is unavailable on this date.'}</span>`;
                return;
            }

            const slots = Array.isArray(data.slots) ? data.slots : [];
            if (slots.length === 0) {
                if (timeInput) timeInput.value = '';
                slotContainer.innerHTML = '<span class="text-xs text-muted">No slots configured for this date.</span>';
                return;
            }

            // Reset previously selected slot if it is booked or unavailable for the newly chosen doctor
            let resetNoticeText = '';
            if (previousSelectedTime) {
                const matchedSlot = slots.find(s => s.time === previousSelectedTime);
                if (!matchedSlot || !matchedSlot.available) {
                    if (timeInput) timeInput.value = '';
                    const statusWord = matchedSlot && matchedSlot.reason
                        ? matchedSlot.reason.toLowerCase()
                        : 'unavailable';
                    resetNoticeText = `Previously selected slot (${formatTime12h(previousSelectedTime)}) is ${statusWord} for ${data.doctor?.name || 'this doctor'} — selection was reset. Please choose an open slot below.`;
                }
            }

            const openCount = slots.filter(s => s.available).length;
            const occupiedCount = slots.length - openCount;

            const header = document.createElement('div');
            header.className = 'slot-preview-header';
            header.textContent = `${data.date_label} (${data.day_name}) · ${data.doctor?.display_name || ''} — ${openCount} open, ${occupiedCount} occupied — Click an open time slot:`;

            const grid = document.createElement('div');
            grid.className = 'slot-chip-grid';

            slots.forEach(function (slot) {
                const chip = document.createElement('button');
                chip.type = 'button';
                chip.className = 'slot-chip ' + (slot.available ? 'is-available' : 'is-disabled');
                chip.dataset.slotTime = slot.time;

                if (timeInput && timeInput.value === slot.time && slot.available) {
                    chip.classList.add('is-selected');
                }
                chip.disabled = !slot.available;
                const statusLabel = slot.available
                    ? 'Open'
                    : (slot.reason === 'Booked' ? 'Occupied' : (slot.reason || 'Unavailable'));
                chip.innerHTML = `<strong>${slot.label}</strong><span>${statusLabel}</span>`;

                if (slot.available) {
                    chip.addEventListener('click', function () {
                        if (timeInput) timeInput.value = slot.time;
                        grid.querySelectorAll('.slot-chip').forEach(c => c.classList.remove('is-selected'));
                        chip.classList.add('is-selected');
                        const notice = slotContainer.querySelector('.slot-reset-notice');
                        if (notice) notice.remove();
                    });
                }
                grid.appendChild(chip);
            });

            slotContainer.innerHTML = '';
            slotContainer.appendChild(header);

            if (resetNoticeText) {
                const noticeEl = document.createElement('div');
                noticeEl.className = 'slot-reset-notice text-xs';
                noticeEl.style.cssText = 'color:#b45309;font-weight:600;margin-top:0.35rem;';
                noticeEl.textContent = resetNoticeText;
                slotContainer.appendChild(noticeEl);
            }

            slotContainer.appendChild(grid);
        } catch (err) {
            if (err.name === 'AbortError') return;
            slotContainer.innerHTML = '<span class="text-xs text-muted">Enter your preferred time above (HH:MM).</span>';
        }
    }

    if (doctorSelect && dateInput && slotContainer) {
        doctorSelect.addEventListener('change', loadLiveSlots);
        dateInput.addEventListener('change', loadLiveSlots);
        if (timeInput) {
            timeInput.addEventListener('change', function () {
                const val = timeInput.value;
                slotContainer.querySelectorAll('.slot-chip').forEach(function (chip) {
                    chip.classList.toggle('is-selected', !chip.disabled && chip.dataset.slotTime === val);
                });
            });
        }
        loadLiveSlots();
    }

    // 8. Admin Doctor Unavailability full-day toggle
    const fullDayToggle = document.querySelector('[data-toggle-block-hours]');
    const blockHoursFields = document.getElementById('blockHoursFields');
    if (fullDayToggle && blockHoursFields) {
        const syncBlockHours = () => {
            blockHoursFields.style.display = fullDayToggle.checked ? 'none' : 'grid';
        };
        fullDayToggle.addEventListener('change', syncBlockHours);
        syncBlockHours();
    }

    // 9. Initialize shared legacy modules if present
    if (typeof initDeleteModal === 'function') initDeleteModal();
    if (typeof initPatientLiveSearch === 'function') initPatientLiveSearch();
    if (typeof initAppointmentFeatures === 'function') initAppointmentFeatures();
});


/* --- public/js/modules/delete-modal.js --- */
/**
 * Shared accessible Delete Confirmation Modal (Admin-only actions).
 * Used across Patient Management, Appointment Management, and Staff Management.
 */
function initDeleteModal() {
    const modal = document.getElementById('global-delete-modal');
    const form = document.getElementById('global-delete-form');
    const titleEl = document.getElementById('global-delete-title');
    const messageEl = document.getElementById('global-delete-message');
    const cancelBtn = document.getElementById('global-delete-cancel');
    const backdrop = document.getElementById('global-delete-backdrop');

    if (!modal || !form) {
        return;
    }

    const openModal = (actionUrl, itemName, itemType = 'record') => {
        form.setAttribute('action', actionUrl);
        if (titleEl) {
            titleEl.textContent = `Delete ${itemType}?`;
        }
        if (messageEl) {
            messageEl.textContent = `You are about to permanently delete ${itemName}. This action cannot be undone.`;
        }
        modal.classList.remove('hidden');
        modal.setAttribute('aria-hidden', 'false');
        cancelBtn?.focus();
    };

    const closeModal = () => {
        modal.classList.add('hidden');
        modal.setAttribute('aria-hidden', 'true');
        form.setAttribute('action', '');
    };

    document.addEventListener('click', (event) => {
        const trigger = event.target.closest('[data-delete-trigger]');
        if (!trigger) {
            return;
        }
        event.preventDefault();
        openModal(
            trigger.getAttribute('data-delete-url') || '',
            trigger.getAttribute('data-delete-name') || 'this record',
            trigger.getAttribute('data-delete-type') || 'Record'
        );
    });

    cancelBtn?.addEventListener('click', closeModal);
    backdrop?.addEventListener('click', closeModal);

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !modal.classList.contains('hidden')) {
            closeModal();
        }
    });
}


/* --- public/js/modules/patients.js --- */
/**
 * Member 2 (Gerald EJ Gonzalvo) — Patient Management JavaScript features:
 * Live debounced search & sex filtering without full page reload.
 */
function initPatientLiveSearch() {
    const form = document.getElementById('patient-search-form');
    const searchInput = document.getElementById('patient-search-input');
    const sexSelect = document.getElementById('patient-sex-filter');
    const container = document.getElementById('patient-table-container');
    const spinner = document.getElementById('patient-search-spinner');

    if (!form || !searchInput || !container) {
        return;
    }

    let debounceTimer = null;
    let activeController = null;

    const fetchPatients = async () => {
        const params = new URLSearchParams(new FormData(form));
        const url = `${form.action}?${params.toString()}`;

        if (activeController) {
            activeController.abort();
        }
        activeController = new AbortController();

        spinner?.classList.remove('hidden');

        try {
            const response = await fetch(url, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    Accept: 'text/html',
                },
                signal: activeController.signal,
            });

            if (response.ok) {
                const html = await response.text();
                container.innerHTML = html;
                window.history.replaceState({}, '', url);
            }
        } catch (err) {
            if (err.name !== 'AbortError') {
                console.error('Patient live search failed:', err);
            }
        } finally {
            spinner?.classList.add('hidden');
        }
    };

    searchInput.addEventListener('input', () => {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(fetchPatients, 300);
    });

    sexSelect?.addEventListener('change', () => {
        fetchPatients();
    });
}


/* --- public/js/modules/appointments.js --- */
/**
 * Member 3 (Anthony Josh Orbiso) — Appointment Management Vanilla JavaScript features:
 * 1. Real-time Date & Clinic Hours validation feedback on create/edit forms.
 * 2. Live Patient Preview card when choosing a patient from the dropdown.
 * 3. Instant date/status filter submission on the appointment index.
 */
function initAppointmentFeatures() {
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
