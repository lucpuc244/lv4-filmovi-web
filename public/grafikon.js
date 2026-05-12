const genreData = [
    {
        name: "Drama",
        count: 14,
        description: "Drama je najzastupljeniji žanr u bazi. Ima najviše emocionalnih i ozbiljnih priča."
    },
    {
        name: "Action",
        count: 7,
        description: "Action filmovi donose borbe, napetost, jurnjave i puno energije."
    },
    {
        name: "Crime",
        count: 7,
        description: "Crime filmovi prikazuju kriminal, mafiju, istrage i moralne dileme."
    },
    {
        name: "Adventure",
        count: 5,
        description: "Adventure filmovi imaju putovanja, izazove i velike filmske avanture."
    },
    {
        name: "Biography",
        count: 4,
        description: "Biography filmovi temelje se na stvarnim osobama ili događajima."
    },
    {
        name: "Sci-Fi",
        count: 2,
        description: "Sci-Fi filmovi bave se tehnologijom, budućnošću, svemirom i znanstvenim idejama."
    },
    {
        name: "Comedy",
        count: 2,
        description: "Comedy filmovi služe za humor, opuštanje i zabavu."
    },
    {
        name: "Horror",
        count: 1,
        description: "Horror koristi strah, napetost i jezivu atmosferu."
    }
];

const examples = {
    Drama: ["The Shawshank Redemption", "Fight Club", "The Green Mile"],
    Action: ["The Dark Knight", "The Matrix", "Gladiator"],
    Crime: ["The Godfather", "Pulp Fiction", "Se7en"],
    Adventure: ["Interstellar", "Back to the Future", "The Lion King"],
    Biography: ["Schindler's List", "The Pianist", "City of God"],
    "Sci-Fi": ["The Matrix", "Terminator 2: Judgment Day"],
    Comedy: ["Back to the Future", "Life Is Beautiful"],
    Horror: ["Psycho"]
};

document.querySelectorAll("[data-genre]").forEach(element => {
    element.addEventListener("click", () => {
        const genre = element.dataset.genre;
        showGenreInfo(genre);

        document.querySelectorAll("[data-genre]").forEach(item => {
            item.classList.remove("selected-genre");
        });

        document.querySelectorAll(`[data-genre="${genre}"]`).forEach(item => {
            item.classList.add("selected-genre");
        });
    });
});

function showGenreInfo(genre) {
    const info = document.getElementById("genreInfo");
    const data = genreData.find(item => item.name === genre);

    if (!data) return;

    const movieList = examples[genre] || [];

    info.innerHTML = `
        <h3>${data.name}</h3>
        <p>${data.description}</p>

        <div class="genre-stats">
            <div>
                <strong>${data.count}</strong>
                <span>filmova u bazi</span>
            </div>

            <div>
                <strong>${Math.round((data.count / 30) * 100)}%</strong>
                <span>od ukupne baze</span>
            </div>
        </div>

        <h4>Primjeri filmova:</h4>
        <ul class="example-list">
            ${movieList.map(movie => `<li>${movie}</li>`).join("")}
        </ul>

        <a href="./index.php" class="primary-link" onclick="event.preventDefault(); window.location.href='./index.php';">Idi na tablicu filmova</a>
    `;

    info.classList.remove("hidden");
    info.scrollIntoView({ behavior: "smooth", block: "center" });
}