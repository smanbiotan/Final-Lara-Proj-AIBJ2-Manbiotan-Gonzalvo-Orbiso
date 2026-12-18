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
