<div id="global-delete-modal" class="modal-overlay hidden" aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="global-delete-title">
    <div id="global-delete-backdrop" class="modal-backdrop"></div>
    <div class="modal-dialog">
        <div class="modal-header">
            <div class="modal-icon-danger">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                </svg>
            </div>
            <div>
                <h3 id="global-delete-title" class="modal-title">Confirm Deletion</h3>
                <p id="global-delete-message" class="modal-text">Are you sure you want to delete this record?</p>
            </div>
        </div>

        <form id="global-delete-form" method="POST" action="" class="modal-actions">
            @csrf
            @method('DELETE')
            <button type="button" id="global-delete-cancel" class="btn btn-secondary">Cancel</button>
            <button type="submit" class="btn btn-danger">Confirm Delete</button>
        </form>
    </div>
</div>
