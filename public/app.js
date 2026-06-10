document.addEventListener('click', (event) => {
    const opener = event.target.closest('[data-modal-target]');
    const closer = event.target.closest('[data-modal-close]');

    if (opener) {
        const modal = document.getElementById(opener.dataset.modalTarget);
        modal?.classList.add('is-open');
        modal?.setAttribute('aria-hidden', 'false');
    }

    if (closer) {
        const modal = closer.closest('.modal');
        modal?.classList.remove('is-open');
        modal?.setAttribute('aria-hidden', 'true');
    }

    if (event.target.classList.contains('modal')) {
        event.target.classList.remove('is-open');
        event.target.setAttribute('aria-hidden', 'true');
    }
});

const searchInput = document.getElementById('appointment-search');
let searchTimer;

if (searchInput && window.axios) {
    searchInput.addEventListener('input', () => {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(async () => {
            const response = await axios.get(searchInput.dataset.searchUrl, {
                params: { q: searchInput.value },
                headers: { Accept: 'application/json' },
            });

            document.getElementById('appointments-table').innerHTML = response.data.html;
            document.getElementById('appointment-count').textContent = response.data.count;
        }, 250);
    });
}
