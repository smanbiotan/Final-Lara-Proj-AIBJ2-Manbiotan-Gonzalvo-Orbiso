@if (session('success'))
    <div data-auto-dismiss role="alert" class="alert alert-success">
        <div class="alert-content">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <div>
                <strong>Success:</strong> {{ session('success') }}
            </div>
        </div>
        <button type="button" onclick="this.closest('[role=alert]').remove()" class="alert-close" aria-label="Dismiss">&times;</button>
    </div>
@endif

@if (session('error'))
    <div role="alert" class="alert alert-error">
        <div class="alert-content">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
            </svg>
            <div>
                <strong>Action Blocked:</strong> {{ session('error') }}
            </div>
        </div>
        <button type="button" onclick="this.closest('[role=alert]').remove()" class="alert-close" aria-label="Dismiss">&times;</button>
    </div>
@endif

@if (session('status'))
    <div data-auto-dismiss role="alert" class="alert alert-info">
        <div class="alert-content">
            <div>{{ session('status') }}</div>
        </div>
        <button type="button" onclick="this.closest('[role=alert]').remove()" class="alert-close" aria-label="Dismiss">&times;</button>
    </div>
@endif
