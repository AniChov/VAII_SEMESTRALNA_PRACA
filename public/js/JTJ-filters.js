const searchInput = document.querySelector('#hladanie-hry');
const gameCards = document.querySelectorAll('.game-card-item');
const statusRadios = document.querySelectorAll('input[name="stav"]');
const genreSelect = document.querySelector('#zaner');
const playerCountInput = document.querySelector('#pocet-hracov');
const sortSelect = document.querySelector('#zoradenie-hier');
const gamesGrid = document.querySelector('.games-grid');
const nameCollator = new Intl.Collator('sk', { numeric: true });

function normalizeText(text) {
    return text.trim()
        .toLocaleLowerCase('sk')
        .normalize('NFD')
        .replace(/\p{M}/gu, '');
}

function filterGames() {
    const query = normalizeText(searchInput.value);
    const selectedStatus = document.querySelector('input[name="stav"]:checked').value;
    const selectedGenre = genreSelect.value;
    const selectedPlayerCount = playerCountInput.valueAsNumber;

    for (const card of gameCards) {
        const title = normalizeText(card.querySelector('h3').textContent);
        const description = normalizeText(
            card.querySelector('.game-card-description').textContent
        );

        const matchesText = title.includes(query) || description.includes(query);
        const matchesStatus = selectedStatus === '' || card.dataset.status === selectedStatus;

        const matchesGenre = selectedGenre === '' || card.dataset.genre === selectedGenre;
        const matchesPlayerCount = Number.isNaN(selectedPlayerCount)
            || Number(card.dataset.players) === selectedPlayerCount;

        card.hidden = !(matchesText && matchesStatus && matchesGenre && matchesPlayerCount);    }
}

searchInput.addEventListener('input', filterGames);

for (const radio of statusRadios) {
    radio.addEventListener('change', filterGames);
}

genreSelect.addEventListener('change', filterGames);
playerCountInput.addEventListener('input', filterGames);

function compareByTitle(first, second) {
    const firstTitle = first.querySelector('h3').textContent.trim();
    const secondTitle = second.querySelector('h3').textContent.trim();

    return nameCollator.compare(firstTitle, secondTitle);
}

function sortGames() {
    const cards = Array.from(gameCards);

    if (sortSelect.value === 'nazov') {
        cards.sort(compareByTitle);
    } else if (sortSelect.value === 'hraci') {
        cards.sort((first, second) => {
            const playerDifference = Number(first.dataset.players)
                - Number(second.dataset.players);

            return playerDifference || compareByTitle(first, second);
        });
    }

    for (const card of cards) {
        gamesGrid.append(card);
    }
}

sortSelect.addEventListener('change', sortGames);
