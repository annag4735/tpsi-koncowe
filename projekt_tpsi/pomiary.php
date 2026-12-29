<?php
require 'sesja.php';
require 'db.php';
require 'funkcje.php';

$id = $_SESSION['id'];
$ostatni = ostatniPomiar($db, $id);

// filtr nad tabelą
$od = $_GET['od'] ?? '';
$sort = $_GET['sort'] ?? 'najnowsze';

if ($sort === 'najwyzsze') {
    $kolejnosc = 'wynik DESC';
} elseif ($sort === 'najnizsze') {
    $kolejnosc = 'wynik';
} else {
    $kolejnosc = 'data DESC, godzina DESC';
}

$q = $db->prepare("SELECT * FROM pomiary WHERE uzytkownik_id = ? AND data >= ? ORDER BY $kolejnosc");
$q->execute([$id, $od]);
$pomiary = $q->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pomiary glukozy- Glucose Guardian</title>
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
                <li><a href="pomiary.php" class="aktywna" >Pomiary glukozy</a></li>
                <li><a href="posilki.php">Posiłki i napoje</a></li>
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
        <h1>Pomiary glukozy</h1>
        <a href="dodaj.php#pomiar" class="przycisk">Dodaj pomiar</a>
        </section>

        <section class="kafelki" aria-label="Podsumowanie pomiarów">

            <article class="kafelek kafelek-glowny">
                <h2>Ostatni pomiar</h2>
                <p class="wartosc"><span id="ostatni-pomiar"><?= $ostatni['wynik'] ?? '-' ?></span> mg/dL</p>
                <?php if ($ostatni): ?>
                    <p class="opis"><?= $ostatni['data'] ?>, <?= $ostatni['godzina'] ?>, <?= opis($ostatni['okolicznosci']) ?></p>
                <?php else: ?>
                    <p class="opis">brak pomiarów</p>
                <?php endif; ?>
            </article>

            <article class="kafelek">
                <h2>Średnia z ostatnich 7 dni</h2>
                <p class="wartosc"><span id="srednia-7-dni">-</span> mg/dL</p>
                <p class="status" id="srednia-status"></p>
            </article>

        </section>

        <section class="karta">
            <h2>Średnia dzienna- ostatnie 7 dni</h2>
            <div class="wykres">
                <canvas id="wykres-glukoza" aria-label="Wykres średniej glukozy z ostatnich 7 dni"></canvas>
            </div>
         </section>

         <aside class="uwagi" aria-label="Uwagi i zalecenia">
            <h2>Uwagi i zalecenia</h2>

            <?php if (!$ostatni): ?>
                <p class="uwaga">Nie ma jeszcze żadnych pomiarów.</p>
            <?php elseif (status($ostatni['wynik'], $ostatni['okolicznosci'], $normy) === 'za niski'): ?>
                <p class="uwaga uwaga-alarm">Ostatni wynik jest za niski (<?= $ostatni['wynik'] ?> mg/dL). Co wtedy zrobić, jest opisane w <a href="poradnik.php">Poradniku</a>.</p>
            <?php elseif (status($ostatni['wynik'], $ostatni['okolicznosci'], $normy) === 'podwyższony'): ?>
                <p class="uwaga uwaga-ostrzezenie">Ostatni wynik jest podwyższony (<?= $ostatni['wynik'] ?> mg/dL). Jeśli to się powtarza, skontaktuj się z lekarzem.</p>
            <?php else: ?>
                <p class="uwaga uwaga-ok">Ostatni wynik jest w normie.</p>
            <?php endif; ?>
         </aside>

        <section class="karta" id="historia">
            <form action="pomiary.php#historia" method="get" class="filtr">
                <label for="od">Od dnia</label>
                <input type="date" name="od" id="od" value="<?= htmlspecialchars($od) ?>">
                <label for="sort">Kolejność</label>
                <select name="sort" id="sort">
                    <option value="najnowsze" <?php if ($sort === 'najnowsze') echo 'selected'; ?>>od najnowszych</option>
                    <option value="najwyzsze" <?php if ($sort === 'najwyzsze') echo 'selected'; ?>>od najwyższych</option>
                    <option value="najnizsze" <?php if ($sort === 'najnizsze') echo 'selected'; ?>>od najniższych</option>
                </select>
                <button type="submit">Pokaż</button>
            </form>
            <div class="tabela-kontener">
                <table class="tabela">
                    <caption>Historia pomiarów</caption>
                    <thead>
                        <tr>
                            <th >Data</th>
                            <th >Godzina</th>
                            <th >Wynik</th>
                            <th >Okoliczności</th>
                            <th >Status</th>
                        </tr>
                    </thead>
                    <tbody id="tabela-pomiary">
                        <?php foreach ($pomiary as $p): ?>
                            <?php $status = status($p['wynik'], $p['okolicznosci'], $normy); ?>
                            <tr>
                                <td><?= $p['data'] ?></td>
                                <td><?= $p['godzina'] ?></td>
                                <td><?= $p['wynik'] ?> mg/dL</td>
                                <td><?= opis($p['okolicznosci']) ?></td>
                                <?php if ($status === 'w normie'): ?>
                                    <td><span class="status"><?= $status ?></span></td>
                                <?php else: ?>
                                    <td><span class="status status-uwaga"><?= $status ?></span></td>
                                <?php endif; ?>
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