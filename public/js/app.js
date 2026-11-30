(function () {
'use strict';

// --- resources/js/modules/delete-modal.js ---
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

// --- resources/js/modules/dashboard-charts.js ---
/**
 * Member 1 (Sherwin Alvin Manbiotan) — Dashboard Chart.js visualizations
 * and quick recent-appointments table filtering.
 */
function initDashboardCharts() {
    const ChartLib = window.Chart;

    const statusCanvas = document.getElementById('appointmentsStatusChart');
    if (statusCanvas && ChartLib) {
        const labels = JSON.parse(statusCanvas.dataset.labels || '[]');
        const values = JSON.parse(statusCanvas.dataset.values || '[]');

        new ChartLib(statusCanvas, {
            type: 'doughnut',
            data: {
                labels,
                datasets: [
                    {
                        label: 'Appointments',
                        data: values,
                        backgroundColor: [
                            '#f59e0b', // Pending (Amber)
                            '#0284c7', // Approved (Sky)
                            '#10b981', // Completed (Emerald)
                            '#f43f5e', // Cancelled (Rose)
                        ],
                        borderColor: '#ffffff',
                        borderWidth: 2,
                        hoverOffset: 6,
                    },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '64%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            usePointStyle: true,
                            padding: 16,
                            font: { size: 12 },
                        },
                    },
                },
            },
        });
    }

    const monthlyCanvas = document.getElementById('appointmentsMonthlyChart');
    if (monthlyCanvas && ChartLib) {
        const labels = JSON.parse(monthlyCanvas.dataset.labels || '[]');
        const values = JSON.parse(monthlyCanvas.dataset.values || '[]');

        new ChartLib(monthlyCanvas, {
            type: 'bar',
            data: {
                labels,
                datasets: [
                    {
                        label: 'Total Appointments',
                        data: values,
                        backgroundColor: 'rgba(13, 148, 136, 0.85)',
                        borderColor: '#0f766e',
                        borderWidth: 1,
                        borderRadius: 6,
                        maxBarThickness: 42,
                    },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0,
                        },
                        grid: {
                            color: '#f1f5f9',
                        },
                    },
                    x: {
                        grid: {
                            display: false,
                        },
                    },
                },
                plugins: {
                    legend: {
                        display: false,
                    },
                },
            },
        });
    }

    // Quick status filter for Recent Appointments table on Admin Dashboard
    const recentFilter = document.getElementById('dashboard-recent-status-filter');
    const recentRows = document.querySelectorAll('[data-recent-appointment-row]');
    if (recentFilter && recentRows.length > 0) {
        recentFilter.addEventListener('change', () => {
            const selected = recentFilter.value;
            recentRows.forEach((row) => {
                const rowStatus = row.getAttribute('data-status') || '';
                const visible = selected === '' || rowStatus === selected;
                row.classList.toggle('hidden', !visible);
            });
        });
    }
}

// --- resources/js/modules/patients.js ---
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

// --- resources/js/modules/appointments.js ---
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

// --- resources/js/app.js ---
/**
 * Clinic Appointment Information Management System — Vanilla JavaScript Entry
 * Pure ES6+ DOM interaction (no Alpine.js, Vue, React, or jQuery)
 */
function initPasswordToggles() {
    document.querySelectorAll('[data-toggle-password]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const targetId = btn.getAttribute('data-toggle-password');
            const input = document.getElementById(targetId);
            if (!input) return;

            const isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';

            const eyeOpen = btn.querySelector('.icon-eye');
            const eyeOff = btn.querySelector('.icon-eye-off');
            if (eyeOpen && eyeOff) {
                eyeOpen.classList.toggle('hidden', isPassword);
                eyeOff.classList.toggle('hidden', !isPassword);
            }

            btn.setAttribute('aria-label', isPassword ? 'Hide password' : 'Show password');
            btn.setAttribute('title', isPassword ? 'Hide password' : 'Show password');
        });
    });
}

function initMobileSidebar() {
    const toggleButtons = document.querySelectorAll('#mobile-sidebar-toggle, [data-sidebar-toggle]');
    const backdrop = document.getElementById('sidebar-backdrop');

    const closeSidebar = () => document.body.classList.remove('sidebar-open');
    const toggleSidebar = () => document.body.classList.toggle('sidebar-open');

    toggleButtons.forEach((btn) => btn.addEventListener('click', toggleSidebar));
    backdrop?.addEventListener('click', closeSidebar);

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && document.body.classList.contains('sidebar-open')) {
            closeSidebar();
        }
    });
}

function initFlashAutoDismiss() {
    document.querySelectorAll('[data-auto-dismiss]').forEach((alertEl) => {
        const delay = parseInt(alertEl.getAttribute('data-auto-dismiss'), 10) || 5000;
        setTimeout(() => {
            alertEl.style.opacity = '0';
            setTimeout(() => alertEl.remove(), 350);
        }, delay);
    });
}

function initGenericModals() {
    document.addEventListener('click', (e) => {
        const openBtn = e.target.closest('[data-modal-open]');
        if (openBtn) {
            const modal = document.getElementById(openBtn.getAttribute('data-modal-open'));
            if (modal) {
                modal.classList.remove('hidden');
                modal.setAttribute('aria-hidden', 'false');
            }
            return;
        }

        const closeBtn = e.target.closest('[data-modal-close]');
        if (closeBtn) {
            const modal = closeBtn.closest('.modal-overlay');
            if (modal) {
                modal.classList.add('hidden');
                modal.setAttribute('aria-hidden', 'true');
            }
        }
    });

    document.addEventListener('keydown', (e) => {
        if (e.key !== 'Escape') return;
        document.querySelectorAll('.modal-overlay:not(.hidden)').forEach((modal) => {
            if (modal.id !== 'global-delete-modal') {
                modal.classList.add('hidden');
                modal.setAttribute('aria-hidden', 'true');
            }
        });
    });
}

document.addEventListener('DOMContentLoaded', () => {
    initPasswordToggles();
    initMobileSidebar();
    initFlashAutoDismiss();
    initGenericModals();
    if (typeof initDeleteModal === 'function') initDeleteModal();
    if (typeof initDashboardCharts === 'function') initDashboardCharts();
    if (typeof initPatientLiveSearch === 'function') initPatientLiveSearch();
    if (typeof initAppointmentFeatures === 'function') initAppointmentFeatures();
});
})();
