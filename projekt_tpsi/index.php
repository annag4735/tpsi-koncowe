<?php
require 'sesja.php';
require 'db.php';
require 'funkcje.php';

$id = $_SESSION['id'];
$ostatni = ostatniPomiar($db, $id);
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Glucose Guardian- strona główna</title>
    <link rel="stylesheet" href="style.css?v=6">
    <link rel="icon" type="image/x-icon" href="images/favicon.ico">
    <script src="lib/chart.umd.js" defer></script>
    <script src="js/wykresy.js?v=7" defer></script>
</head>
<body>
    <header>
    <a href="index.php" class="logo">
        <img src="images/logo.png" alt="Logo Glucose Guardian" width="44" height="44">
        <span>Glucose Guardian</span>
    </a>
</header>
<nav aria-label="Menu główne">
    <ul class="menu">
        <li><a href="index.php" class="aktywna">Pulpit</a></li>
        <li>
            <button type="button" class="menu-statystyki">Statystyki</button>
            <ul class="podmenu">
                <li><a href="pomiary.php">Pomiary glukozy</a></li>
                <li><a href="posilki.php">Posiłki i napoje</a></li>
                <li><a href="samopoczucie.php">Samopoczucie</a></li>
            </ul>
        </li>
        <li><a href="poradnik.php">Poradnik</a></li>
        <li><a href="profil.php">Profil pacjenta</a></li>
    </ul>
</nav>
    
    <main>
        <section class="powitanie">
            <h1> Witaj!</h1>
            <p>Twoje wyniki z ostatnich 7 dni</p>
        </section>

        <section class="dzialania" aria-label="Dodaj wpis">
            <a href="dodaj.php" class="przycisk">Dodaj pomiar</a>
            <a href="dodaj.php#posilek" class="przycisk-jasny">Dodaj posiłek</a>
            <a href="dodaj.php#napoj" class="przycisk-jasny">Dodaj napój</a>
            <a href="dodaj.php#samopoczucie" class="przycisk-jasny">Dodaj samopoczucie</a>
        </section>
        
        <section class="kafelki" aria-label="Podsumowanie">

            <article class="kafelek kafelek-glowny">
                <h2>Ostatni pomiar glukozy</h2>
                <p class="wartosc"><span id="ostatni-pomiar"><?= $ostatni['wynik'] ?? '-' ?></span> mg/dL</p>
                <?php if ($ostatni): ?>
                    <p class="opis"><?= $ostatni['data'] ?>, <?= $ostatni['godzina'] ?>, <?= opis($ostatni['okolicznosci']) ?></p>
                <?php else: ?>
                    <p class="opis">brak pomiarów</p>
                <?php endif; ?>
            </article>

             <article class="kafelek">
                <h2>Średnia z 7 dni</h2>
                <p class="wartosc"><span id="srednia-7-dni">-</span> mg/dL</p>
                <p class="status" id="srednia-status"></p>
            </article>

             <article class="kafelek">
                <h2>Pomiary w tym tygodniu</h2>
                <p class="wartosc"><span id="liczba-pomiarow">0</span></p>
            </article>

             <article class="kafelek">
                <h2>Kalorie do tej pory</h2>
                <p class="wartosc"><span id="kcal-dzis"><?= kcalDzis($db, $id) ?></span> kcal</p>
            </article>

             <article class="kafelek">
                <h2>Woda do tej pory</h2>
                <p class="wartosc"><span id="woda-dzis"><?= wodaDzis($db, $id) ?></span> l</p>
            </article>
        </section>


        <section class="karta">
            <h2>Glukoza-ostatnie 7 dni</h2>
            <div class="wykres">
                <canvas id="wykres-glukoza" aria-label="Wykres średniej glukozy z ostatnich 7 dni"></canvas>
            </div>
        </section>

        <section class="karta">
            <h2>Kalorie-ostatnie 7 dni</h2>
            <div class="wykres">
                <canvas id="wykres-kcal" aria-label="Wykres kalorii z ostatnich 7 dni"></canvas>
            </div>
        </section>

        <section class="karta">
            <h2>Woda-ostatnie 7 dni</h2>
            <div class="wykres">
                <canvas id="wykres-woda" aria-label="Wykres wypitej wody z ostatnich 7 dni"></canvas>
            </div>
        </section>
    </main>
    <footer>
        <p> 2026 Glucose Guardian, Projekt TPSI, grupa 2, IBM</p>
    </footer>
</body>
</html>