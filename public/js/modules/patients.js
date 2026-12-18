/**
 * Member 2 (Gerald EJ Gonzalvo) — Patient Management JavaScript features:
 * Live debounced search & sex filtering without full page reload.
 */
export function initPatientLiveSearch() {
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
