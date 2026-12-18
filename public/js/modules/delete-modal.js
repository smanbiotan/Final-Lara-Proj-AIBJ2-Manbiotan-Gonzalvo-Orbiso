/**
 * Shared accessible Delete Confirmation Modal (Admin-only actions).
 * Used across Patient Management, Appointment Management, and Staff Management.
 */
export function initDeleteModal() {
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
