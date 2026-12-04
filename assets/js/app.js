'use strict';

const authDialog = document.querySelector('.auth-dialog');
if (authDialog) {
    if (authDialog.open) {
        authDialog.close();
    }
    authDialog.showModal();

    authDialog.querySelector('[data-close-dialog]')?.addEventListener('click', () => {
        authDialog.close();
    });

    authDialog.addEventListener('click', (event) => {
        if (event.target === authDialog) {
            authDialog.close();
        }
    });
}

document.querySelectorAll('form[data-confirm]').forEach((form) => {
    form.addEventListener('submit', (event) => {
        if (!window.confirm(form.dataset.confirm)) {
            event.preventDefault();
        }
    });
});

const searchInput = document.querySelector('#pet-search');
if (searchInput) {
    const cards = [...document.querySelectorAll('.pet-card')];
    const status = document.querySelector('#search-status');
    const emptyResult = document.querySelector('#no-pets-match');
    let timer;

    searchInput.addEventListener('input', () => {
        window.clearTimeout(timer);
        const query = searchInput.value.trim();
        timer = window.setTimeout(async () => {
            try {
                const response = await fetch(`api/pets.php?q=${encodeURIComponent(query)}`, {
                    headers: { Accept: 'application/json' },
                    credentials: 'same-origin',
                });
                if (!response.ok) {
                    throw new Error('Search is temporarily unavailable.');
                }
                const pets = await response.json();
                const matchingIds = new Set(pets.map((pet) => String(pet.pet_id)));
                cards.forEach((card) => {
                    const editLink = card.querySelector('a[href*="pets/edit"]');
                    const petId = new URL(editLink.href).searchParams.get('id');
                    card.hidden = !matchingIds.has(petId);
                });
                emptyResult.hidden = pets.length !== 0;
                status.textContent = query ? `${pets.length} pet${pets.length === 1 ? '' : 's'} found.` : '';
            } catch (error) {
                status.textContent = error.message;
                cards.forEach((card) => { card.hidden = false; });
                emptyResult.hidden = true;
            }
        }, 180);
    });
}
