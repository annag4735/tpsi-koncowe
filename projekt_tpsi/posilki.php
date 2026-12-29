<?php
require 'sesja.php';
require 'db.php';
require 'funkcje.php';

$id = $_SESSION['id'];
$woda = wodaDzis($db, $id);

// filtr nad tabelą
$od = $_GET['od'] ?? '';
$sort = $_GET['sort'] ?? 'najnowsze';

if ($sort === 'kcal') {
    $kolejnosc = 'kcal DESC';
} elseif ($sort === 'weglowodany') {
    $kolejnosc = 'weglowodany DESC';
} else {
    $kolejnosc = 'data DESC, godzina DESC';
}

$q = $db->prepare("SELECT * FROM posilki WHERE uzytkownik_id = ? AND data >= ? ORDER BY $kolejnosc");
$q->execute([$id, $od]);
$posilki = $q->fetchAll(PDO::FETCH_ASSOC);

$q = $db->prepare("SELECT * FROM napoje WHERE uzytkownik_id = ? ORDER BY data DESC, godzina DESC");
$q->execute([$id]);
$napoje = $q->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Posiłki i napoje- Glucose Guardian</title>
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
        <li><a href="index.php">Pulpit</a></li>
        <li>
            <button type="button" class="menu-statystyki">Statystyki</button>
            <ul class="podmenu">
                <li><a href="pomiary.php">Pomiary glukozy</a></li>
                <li><a href="posilki.php" class= "aktywna">Posiłki i napoje</a></li>
                <li><a href="samopoczucie.php">Samopoczucie</a></li>
            </ul>
        </li>
        <li><a href="poradnik.php">Poradnik</a></li>
        <li><a href="profil.php">Profil pacjenta</a></li>
    </ul>
</nav>
    
    <main>
        <section class="naglowek-strony">
            <p>Statystyki</p>
            <h1>Posiłki i napoje</h1>
            <a href="dodaj.php#posilek" class="przycisk">Dodaj posiłek</a>
            <a href="dodaj.php#napoj" class="przycisk-jasny">Dodaj napój</a>
        </section>

        <section class="kafelki" aria-label="Podsumowanie posiłków">

            <article class="kafelek">
                <h2>Kalorie do tej pory</h2>
                <p class="wartosc"><span id="kcal-dzis"><?= kcalDzis($db, $id) ?></span> kcal </p>
            </article>

            <article class="kafelek">
                <h2>Średnio kcal przez 7 dni</h2>
                <p class="wartosc"><span id="srednia-kcal">-</span> kcal </p>
                <p class="opis">dziennie</p>
            </article>

            <article class="kafelek">
                <h2>Średnio wody</h2>
                <p class="wartosc"><span id="srednia-woda">-</span>  l </p>
                <p class="opis">dziennie</p>
            </article>
        </section>

        <aside class="uwagi" aria-label="Uwagi i zalecenia">
            <h2>Uwagi i zalecenia</h2>

            <p class="uwaga">Dzisiaj wypito <?= $woda ?> l wody.</p>
        </aside>

        <section class="karta" aria-label="Posiłki">
            <h2>Posiłki</h2>

            <h3>Kalorie - ostatnie 7 dni</h3>
            <div class="wykres">
                <canvas id="wykres-kcal" aria-label="Wykres kalorii z ostatnich 7 dni"></canvas>
            </div>

            <form action="posilki.php#historia" method="get" class="filtr" id="historia">
                <label for="od">Od dnia</label>
                <input type="date" name="od" id="od" value="<?= htmlspecialchars($od) ?>">
                <label for="sort">Kolejność</label>
                <select name="sort" id="sort">
                    <option value="najnowsze" <?php if ($sort === 'najnowsze') echo 'selected'; ?>>od najnowszych</option>
                    <option value="kcal" <?php if ($sort === 'kcal') echo 'selected'; ?>>najwięcej kcal</option>
                    <option value="weglowodany" <?php if ($sort === 'weglowodany') echo 'selected'; ?>>najwięcej węglowodanów</option>
                </select>
                <button type="submit">Pokaż</button>
            </form>
            <div class="tabela-kontener">
                <table class="tabela">
                    <caption>Historia posiłków</caption>
                    <thead>
                        <tr>
                            <th >Data</th>
                            <th >Godzina</th>
                            <th >Kalorie</th>
                            <th >Węglowodany</th>
                            <th >Białko</th>
                            <th >Tłuszcze</th>
                        </tr>
                    </thead>
                    <tbody id="tabela-posilki">
                        <?php foreach ($posilki as $p): ?>
                            <tr>
                                <td><?= $p['data'] ?></td>
                                <td><?= $p['godzina'] ?></td>
                                <td><?= $p['kcal'] ?> kcal</td>
                                <td><?= $p['weglowodany'] ?> g</td>
                                <td><?= $p['bialko'] ?> g</td>
                                <td><?= $p['tluszcze'] ?> g</td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <section class="karta" aria-label="Napoje">
            <h2>Napoje</h2>

            <h3>Woda - ostatnie 7 dni</h3>
            <div class="wykres">
                <canvas id="wykres-woda" aria-label="Wykres wypitej wody z ostatnich 7 dni"></canvas>
            </div>

            <div class="tabela-kontener">
                <table class="tabela">
                    <caption>Historia picia wody</caption>
                    <thead>
                        <tr>
                            <th >Data</th>
                            <th >Godzina</th>
                            <th >Ilość</th>
                        </tr>
                    </thead>
                    <tbody id="tabela-napoje">
                        <?php foreach ($napoje as $n): ?>
                            <tr>
                                <td><?= $n['data'] ?></td>
                                <td><?= $n['godzina'] ?></td>
                                <td><?= $n['woda'] ?> l</td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
    <footer>
        <p> 2026 Glucose Guardian, Projekt TPSI, grupa 2, IBM</p>
    </footer>
</body>
</html>