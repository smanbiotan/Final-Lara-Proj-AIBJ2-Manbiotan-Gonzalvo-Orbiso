import { initDeleteModal } from './modules/delete-modal.js';
import { initDashboardCharts } from './modules/dashboard-charts.js';
import { initPatientLiveSearch } from './modules/patients.js';
import { initAppointmentFeatures } from './modules/appointments.js';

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
