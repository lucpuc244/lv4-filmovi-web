document.addEventListener("DOMContentLoaded", () => {
    let sviFilmovi = [];

    let watchlist = JSON.parse(localStorage.getItem("watchlist")) || [];
    let watched = JSON.parse(localStorage.getItem("watched")) || [];
    let ratings = JSON.parse(localStorage.getItem("ratings")) || {};

    fetch("/movies.csv")
        .then(res => res.text())
        .then(csv => {
            const parsed = Papa.parse(csv, {
                header: true,
                skipEmptyLines: true
            });

            sviFilmovi = parsed.data.map(film => ({
                naslov: film.Naslov,
                zanr: film.Zanr,
                godina: Number(film.Godina),
                trajanje: Number(film.Trajanje_min),
                ocjena: Number(film.Ocjena),
                reziser: film.Rezisery,
                zemlja: film.Zemlja_porijekla,
                slika: napraviImeSlike(film.Naslov)
            }));

            popuniZanrove(sviFilmovi);
            prikaziFilmove(sviFilmovi);
            osvjeziWatchlistu();
        });

    function napraviImeSlike(naslov) {
        const custom = {
            "The Lord of the Rings: The Return of the King": "lord-of-the-rings-return-of-the-king.jpg",
            "Il Buono, il Brutto, il Cattivo": "il-buono-il-brutto-il-cattivo.jpg",
            "Star Wars: Episode IV - A New Hope": "star-wars-a-new-hope.jpg",
            "Terminator 2: Judgment Day": "terminator-2-judgment-day.jpg"
        };

        if (custom[naslov]) {
            return custom[naslov];
        }

        return naslov
            .toLowerCase()
            .replace(/'/g, "")
            .replace(/:/g, "")
            .replace(/\./g, "")
            .replace(/,/g, "")
            .replace(/&/g, "and")
            .replace(/\s+/g, "-")
            .replace(/-+/g, "-") + ".jpg";
    }

    function prikaziFilmove(lista) {
        const tbody = document.getElementById("moviesTable");
        tbody.innerHTML = "";

        lista.forEach((film, index) => {
            const jeNaListi = watchlist.some(f => f.naslov === film.naslov);
            const jeOdgledan = watched.some(f => f.naslov === film.naslov);

            tbody.innerHTML += `
                <tr class="${jeOdgledan ? "watched-row" : ""}" data-naslov="${film.naslov}">
                    <td>${index + 1}</td>
                    <td class="clickable-title">${film.naslov}</td>
                    <td>${film.zanr}</td>
                    <td>${film.godina}</td>
                    <td>${film.trajanje} min</td>
                    <td>${film.ocjena}</td>
                    <td>${film.reziser}</td>
                    <td>${film.zemlja}</td>
                    <td>
                        <button class="watch-btn" data-naslov="${film.naslov}">
                            ${jeNaListi ? "Dodano" : "Želim gledati"}
                        </button>

                        <button class="toggle-watched-btn" data-naslov="${film.naslov}">
                            ${jeOdgledan ? "Vrati u bijelo" : "Odgledano"}
                        </button>
                    </td>
                </tr>
            `;
        });

        document.querySelectorAll("tbody tr").forEach(row => {
            row.addEventListener("click", event => {
                if (event.target.tagName.toLowerCase() === "button") return;

                const film = sviFilmovi.find(f => f.naslov === row.dataset.naslov);
                prikaziPreview(film);
            });
        });

        document.querySelectorAll(".watch-btn").forEach(button => {
            button.addEventListener("click", () => {
                const film = sviFilmovi.find(f => f.naslov === button.dataset.naslov);
                dodajUWatchlistu(film);
            });
        });

        document.querySelectorAll(".toggle-watched-btn").forEach(button => {
            button.addEventListener("click", () => {
                toggleOdgledano(button.dataset.naslov);
            });
        });
    }

    function prikaziPreview(film) {
        const preview = document.getElementById("moviePreview");
        const jeOdgledan = watched.some(f => f.naslov === film.naslov);
        const userRating = ratings[film.naslov];

        preview.innerHTML = `
            <div class="preview-card">
                <img 
                    src="/posteri/${film.slika}" 
                    alt="Poster filma ${film.naslov}"
                    onerror="this.src='/posteri/placeholder.jpg'"
                >

                <h3>${film.naslov}</h3>
                <p>${film.zanr} • ${film.godina}</p>
                <p><strong>IMDb ocjena:</strong> ${film.ocjena}</p>

                ${
                    jeOdgledan
                    ? `
                        <div class="rating-box">
                            <p><strong>Tvoja ocjena:</strong> ${userRating ? userRating + "/10" : "Nisi još ocijenio"}</p>

                            <select id="ratingSelect">
                                <option value="">Odaberi ocjenu</option>
                                <option value="1">1/10</option>
                                <option value="2">2/10</option>
                                <option value="3">3/10</option>
                                <option value="4">4/10</option>
                                <option value="5">5/10</option>
                                <option value="6">6/10</option>
                                <option value="7">7/10</option>
                                <option value="8">8/10</option>
                                <option value="9">9/10</option>
                                <option value="10">10/10</option>
                            </select>

                            <button id="saveRatingBtn">Spremi ocjenu</button>
                        </div>
                    `
                    : `<p class="preview-note">Označi film kao odgledan da ga možeš ocijeniti.</p>`
                }
            </div>
        `;

        if (jeOdgledan) {
            const select = document.getElementById("ratingSelect");
            const saveBtn = document.getElementById("saveRatingBtn");

            if (userRating) {
                select.value = userRating;
            }

            saveBtn.addEventListener("click", () => {
                if (select.value === "") return;

                ratings[film.naslov] = select.value;
                localStorage.setItem("ratings", JSON.stringify(ratings));
                prikaziPreview(film);
            });
        }
    }

    function popuniZanrove(lista) {
        const select = document.getElementById("genreFilter");
        const sviZanrovi = new Set();

        lista.forEach(film => {
            film.zanr.split(",").forEach(z => {
                sviZanrovi.add(z.trim());
            });
        });

        [...sviZanrovi].sort().forEach(zanr => {
            select.innerHTML += `<option value="${zanr}">${zanr}</option>`;
        });
    }

    function filtriraj() {
        const search = document.getElementById("searchInput").value.toLowerCase();
        const genre = document.getElementById("genreFilter").value;
        const sort = document.getElementById("sortSelect").value;

        let rezultat = sviFilmovi.filter(film => {
            const naslovOK = film.naslov.toLowerCase().includes(search);
            const zanroviFilma = film.zanr.split(",").map(z => z.trim());
            const zanrOK = genre === "" || zanroviFilma.includes(genre);

            return naslovOK && zanrOK;
        });

        if (sort === "year-desc") rezultat.sort((a, b) => b.godina - a.godina);
        if (sort === "year-asc") rezultat.sort((a, b) => a.godina - b.godina);
        if (sort === "rating-desc") rezultat.sort((a, b) => b.ocjena - a.ocjena);
        if (sort === "rating-asc") rezultat.sort((a, b) => a.ocjena - b.ocjena);

        prikaziFilmove(rezultat);
    }

    function dodajUWatchlistu(film) {
        const vecPostoji = watchlist.some(f => f.naslov === film.naslov);
        const jeOdgledan = watched.some(f => f.naslov === film.naslov);

        if (!vecPostoji && !jeOdgledan) {
            watchlist.push(film);
        }

        spremiListe();
        osvjeziWatchlistu();
        filtriraj();
    }

    function makniIzWatchliste(naslov) {
        watchlist = watchlist.filter(f => f.naslov !== naslov);

        spremiListe();
        osvjeziWatchlistu();
        filtriraj();
    }

    function oznaciKaoOdgledano(naslov) {
        const film = watchlist.find(f => f.naslov === naslov) || sviFilmovi.find(f => f.naslov === naslov);

        if (!watched.some(f => f.naslov === naslov)) {
            watched.push(film);
        }

        watchlist = watchlist.filter(f => f.naslov !== naslov);

        spremiListe();
        osvjeziWatchlistu();
        filtriraj();
        prikaziPreview(film);
    }

    function toggleOdgledano(naslov) {
        const jeOdgledan = watched.some(f => f.naslov === naslov);
        const film = sviFilmovi.find(f => f.naslov === naslov);

        if (jeOdgledan) {
            watched = watched.filter(f => f.naslov !== naslov);
            delete ratings[naslov];
        } else {
            if (film) {
                watched.push(film);
                watchlist = watchlist.filter(f => f.naslov !== naslov);
            }
        }

        spremiListe();
        osvjeziWatchlistu();
        filtriraj();

        if (film) {
            prikaziPreview(film);
        }
    }

    function osvjeziWatchlistu() {
        const count = document.getElementById("watchlistCount");
        const container = document.getElementById("watchlistItems");

        count.textContent = watchlist.length;
        container.innerHTML = "";

        if (watchlist.length === 0) {
            container.innerHTML = `<p class="empty-list">Nema filmova na listi.</p>`;
            return;
        }

        watchlist.forEach(film => {
            container.innerHTML += `
                <article class="watchlist-card">
                    <div>
                        <h3>${film.naslov}</h3>
                        <p>${film.zanr} • ${film.godina} • Ocjena: ${film.ocjena}</p>
                    </div>

                    <div class="watchlist-actions">
                        <button class="watched-btn" data-naslov="${film.naslov}">
                            Odgledao sam
                        </button>

                        <button class="remove-btn" data-naslov="${film.naslov}">
                            Makni s liste
                        </button>
                    </div>
                </article>
            `;
        });

        document.querySelectorAll(".watched-btn").forEach(button => {
            button.addEventListener("click", () => {
                oznaciKaoOdgledano(button.dataset.naslov);
            });
        });

        document.querySelectorAll(".remove-btn").forEach(button => {
            button.addEventListener("click", () => {
                makniIzWatchliste(button.dataset.naslov);
            });
        });
    }

    function spremiListe() {
        localStorage.setItem("watchlist", JSON.stringify(watchlist));
        localStorage.setItem("watched", JSON.stringify(watched));
        localStorage.setItem("ratings", JSON.stringify(ratings));
    }

    document.getElementById("searchInput").addEventListener("input", filtriraj);
    document.getElementById("genreFilter").addEventListener("change", filtriraj);
    document.getElementById("sortSelect").addEventListener("change", filtriraj);

    document.getElementById("watchlistToggle").addEventListener("click", () => {
        document.getElementById("watchlistPanel").classList.toggle("hidden");
    });
});