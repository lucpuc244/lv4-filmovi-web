<?php
require_once 'includes/auth.php';
$title = 'Grafikon';
$extra_css = ['public/grafikon_vhs.css'];
include 'includes/header.php';
?>
<section class="panel graph-vhs-panel">
    <h2>Grafikon</h2>
    <p class="muted">Klikni na žanr i vidi detalje.</p>

    <div class="graph-grid">
        <article class="chart-card">
            <h3>Donut grafikon</h3>
            <div class="donut-box">
                <div class="donut-chart"></div>
                <div class="donut-center">
                    <strong>30</strong>
                    <span>filmova</span>
                </div>
            </div>
            <p class="hint">Klikni na žanr u sažetku ili histogramu 👇</p>
        </article>

        <article class="chart-card">
            <h3>Sažetak žanrova</h3>
            <ul class="genre-list">
                <li data-genre="Drama"><span class="dot drama"></span> Drama <strong>14</strong></li>
                <li data-genre="Action"><span class="dot action"></span> Action <strong>7</strong></li>
                <li data-genre="Crime"><span class="dot crime"></span> Crime <strong>7</strong></li>
                <li data-genre="Adventure"><span class="dot adventure"></span> Adventure <strong>5</strong></li>
                <li data-genre="Biography"><span class="dot biography"></span> Biography <strong>4</strong></li>
                <li data-genre="Sci-Fi"><span class="dot scifi"></span> Sci-Fi <strong>2</strong></li>
                <li data-genre="Comedy"><span class="dot comedy"></span> Comedy <strong>2</strong></li>
                <li data-genre="Horror"><span class="dot horror"></span> Horror <strong>1</strong></li>
            </ul>
        </article>
    </div>

    <section class="chart-card bars-card">
        <h3>Histogram žanrova</h3>
        <div class="bar-chart">
            <div class="bar-item" data-genre="Drama"><div class="bar drama-bar"></div><span>Drama</span></div>
            <div class="bar-item" data-genre="Action"><div class="bar action-bar"></div><span>Action</span></div>
            <div class="bar-item" data-genre="Crime"><div class="bar crime-bar"></div><span>Crime</span></div>
            <div class="bar-item" data-genre="Adventure"><div class="bar adventure-bar"></div><span>Adventure</span></div>
            <div class="bar-item" data-genre="Biography"><div class="bar biography-bar"></div><span>Biography</span></div>
            <div class="bar-item" data-genre="Sci-Fi"><div class="bar scifi-bar"></div><span>Sci-Fi</span></div>
            <div class="bar-item" data-genre="Comedy"><div class="bar comedy-bar"></div><span>Comedy</span></div>
            <div class="bar-item" data-genre="Horror"><div class="bar horror-bar"></div><span>Horror</span></div>
        </div>
    </section>

    <section id="genreInfo" class="chart-card genre-info hidden">
        <h3>Klikni na žanr</h3>
        <p>Odaberi žanr iz sažetka ili histograma.</p>
    </section>
</section>
<script src="public/grafikon.js"></script>
<?php include 'includes/footer.php'; ?>
