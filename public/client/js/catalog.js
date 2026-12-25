// A plain GET remains available without JavaScript or after a failed request.
(() => {
    const form = document.querySelector('#catalog-form');
    if (!form || !window.fetch || !window.AbortController) return;
    const results = document.querySelector('#catalog-results');
    let timer, active;
    function refresh(delay) {
        clearTimeout(timer);
        active?.abort();
        const request = new AbortController();
        active = request;
        const url = new URL(form.action);
        for (const [name, value] of new FormData(form)) {
            if (value.trim()) url.searchParams.set(name, value.trim());
        }
        results.setAttribute('aria-busy', 'true');
        timer = setTimeout(async () => {
            try {
                const response = await fetch(url, {
                    headers: {'X-Catalog-View': 'grid', 'Accept': 'text/html'},
                    signal: request.signal
                });
                if (!response.ok || response.redirected) throw new Error('Unavailable');
                const html = await response.text();
                if (request.signal.aborted) return;
                results.innerHTML = html;
                history.replaceState(null, '', url);
            } catch {
                if (!request.signal.aborted) location.assign(url);
            } finally {
                if (request === active) results.removeAttribute('aria-busy');
            }
        }, delay);
    }
    form.addEventListener('submit', event => {
        event.preventDefault();
        refresh(0);
    });
    form.querySelector('input').addEventListener('input', () => refresh(220));
    form.querySelectorAll('select').forEach(field =>
        field.addEventListener('change', () => refresh(0))
    );
})();
