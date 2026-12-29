<?php
require 'sesja.php';
require 'db.php';
require 'funkcje.php';

$komunikat = '';
$czyBlad = false;

if (isset($_GET['zapisano'])) {
    $komunikat = 'Wpis został zapisany.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $typ = $_POST['typ'] ?? '';
    $data = $_POST['data'] ?? '';
    $godzina = $_POST['godzina'] ?? '';
    $blad = '';

    // walidacja
    if ($data === '' || $godzina === '') {
        $blad = 'Podaj datę i godzinę.';
    } elseif ($data . $godzina > date('Y-m-dH:i')) {
        $blad = 'Data i godzina nie mogą być z przyszłości.';
    } elseif ($typ === 'pomiar') {
        $wynik = $_POST['wynik'] ?? '';
        $okol = $_POST['okolicznosci'] ?? '';
        $g = $normy['glukoza'];
        if (!is_numeric($wynik) || $wynik < $g['min'] || $wynik > $g['max']) {
            $blad = 'Wynik musi być z zakresu ' . $g['min'] . '-' . $g['max'] . ' mg/dL.';
        } elseif ($okol !== 'na_czczo' && $okol !== 'po_posilku') {
            $blad = 'Wybierz okoliczności pomiaru.';
        }
    } elseif ($typ === 'posilek') {
        $kcal = $_POST['kcal'] ?? '';
        $w = $_POST['weglowodany'] ?? '';
        $b = $_POST['bialko'] ?? '';
        $t = $_POST['tluszcze'] ?? '';
        $k = $normy['kalorie'];
        $m = $normy['makroskladniki'];
        if (!is_numeric($kcal) || $kcal < $k['min'] || $kcal > $k['max']) {
            $blad = 'Kcal muszą być z zakresu ' . $k['min'] . '-' . $k['max'] . '.';
        } else {
            foreach ([$w, $b, $t] as $v) {
                if (!is_numeric($v) || $v < $m['min'] || $v > $m['max']) {
                    $blad = 'Węglowodany, białko i tłuszcze muszą być z zakresu ' . $m['min'] . '-' . $m['max'] . ' g.';
                }
            }
        }
    } elseif ($typ === 'napoj') {
        $woda = $_POST['woda'] ?? '';
        $n = $normy['woda'];
        if (!is_numeric($woda) || $woda < $n['min'] || $woda > $n['max']) {
            $blad = 'Woda musi być z zakresu ' . $n['min'] . '-' . $n['max'] . ' l.';
        }
    } elseif ($typ === 'samopoczucie') {
        $fiz = $_POST['objawy_fizyczne'] ?? [];
        $psy = $_POST['objawy_psychiczne'] ?? [];
        if (!$fiz && !$psy) {
            $blad = 'Zaznacz przynajmniej jeden objaw.';
        }
    } else {
        $blad = 'Nieznany formularz.';
    }

    // zapis
    if ($blad !== '') {
        $komunikat = $blad;
        $czyBlad = true;
    } else {
        $id = $_SESSION['id'];

        if ($typ === 'pomiar') {
            $q = $db->prepare("INSERT INTO pomiary (data, godzina, wynik, okolicznosci, uzytkownik_id) VALUES (?, ?, ?, ?, ?)");
            $q->execute([$data, $godzina, $wynik, $okol, $id]);
        } elseif ($typ === 'posilek') {
            $q = $db->prepare("INSERT INTO posilki (data, godzina, kcal, weglowodany, bialko, tluszcze, uzytkownik_id) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $q->execute([$data, $godzina, $kcal, $w, $b, $t, $id]);
        } elseif ($typ === 'napoj') {
            $q = $db->prepare("INSERT INTO napoje (data, godzina, woda, uzytkownik_id) VALUES (?, ?, ?, ?)");
            $q->execute([$data, $godzina, $woda, $id]);
        } else {
            $q = $db->prepare("INSERT INTO samopoczucie (data, godzina, objawy_fizyczne, objawy_psychiczne, uzytkownik_id) VALUES (?, ?, ?, ?, ?)");
            $q->execute([$data, $godzina, polacz($fiz), polacz($psy), $id]);
        }

        // żeby po odświeżeniu nie zapisało się drugi raz
        header('Location: dodaj.php?zapisano=1');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Glucose Guardian – dodaj wpis</title>
    <link rel="stylesheet" href="style.css?v=6">
    <script src="js/slowniki.js" defer></script>
    <link rel="icon" type="image/x-icon" href="images/favicon.ico">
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
        <h1>Dodaj wpis</h1>
    </section>

    <?php if ($komunikat !== ''): ?>
        <p class="uwaga <?= $czyBlad ? 'uwaga-alarm' : 'uwaga-ok' ?>" role="status"><?= htmlspecialchars($komunikat) ?></p>
    <?php endif; ?>

    <section id="pomiar" class="karta">
        <h2>Pomiar glukozy</h2>
        <form action="dodaj.php" method="post">
            <input type="hidden" name="typ" value="pomiar">

            <p>
                <label for="pomiar-data">Data</label>
                <input type="date" name="data" id="pomiar-data" value="<?= date('Y-m-d') ?>" max="<?= date('Y-m-d') ?>" required>
            </p>
            <p>
                <label for="pomiar-godzina">Godzina</label>
                <input type="time" name="godzina" id="pomiar-godzina" value="<?= date('H:i') ?>" required>
            </p>
            <p>
                <label for="pomiar-wynik">Wynik [mg/dL]</label>
                <input type="number" name="wynik" id="pomiar-wynik" min="10" max="600" step="1" required>
            </p>

            <fieldset>
                <legend>Okoliczności</legend>
                <label><input type="radio" name="okolicznosci" value="na_czczo" required> Na czczo</label><br>
                <label><input type="radio" name="okolicznosci" value="po_posilku"> Po posiłku</label><br>
            </fieldset>

            <button type="submit">Dodaj pomiar</button>
        </form>
    </section>

    <section id="posilek" class="karta">
        <h2>Posiłek</h2>
        <form action="dodaj.php" method="post">
            <input type="hidden" name="typ" value="posilek">

            <p>
                <label for="posilek-data">Data</label>
                <input type="date" name="data" id="posilek-data" value="<?= date('Y-m-d') ?>" max="<?= date('Y-m-d') ?>" required>
            </p>
            <p>
                <label for="posilek-godzina">Godzina</label>
                <input type="time" name="godzina" id="posilek-godzina" value="<?= date('H:i') ?>" required>
            </p>
            <p>
                <label for="posilek-kcal">Liczba kcal</label>
                <input type="number" name="kcal" id="posilek-kcal" min="0" max="6000" step="1" required>
            </p>
            <p>
                <label for="posilek-weglowodany">Węglowodany [g]</label>
                <input type="number" name="weglowodany" id="posilek-weglowodany" min="0" max="1000" step="0.1" required>
            </p>
            <p>
                <label for="posilek-bialko">Białko [g]</label>
                <input type="number" name="bialko" id="posilek-bialko" min="0" max="1000" step="0.1" required>
            </p>
            <p>
                <label for="posilek-tluszcze">Tłuszcze [g]</label>
                <input type="number" name="tluszcze" id="posilek-tluszcze" min="0" max="1000" step="0.1" required>
            </p>

            <button type="submit">Dodaj posiłek</button>
        </form>
    </section>

    <section id="napoj" class="karta">
        <h2>Woda</h2>
        <form action="dodaj.php" method="post">
            <input type="hidden" name="typ" value="napoj">

            <p>
                <label for="napoj-data">Data</label>
                <input type="date" name="data" id="napoj-data" value="<?= date('Y-m-d') ?>" max="<?= date('Y-m-d') ?>" required>
            </p>
            <p>
                <label for="napoj-godzina">Godzina</label>
                <input type="time" name="godzina" id="napoj-godzina" value="<?= date('H:i') ?>" required>
            </p>
            <p>
                <label for="napoj-woda">Woda [l]</label>
                <input type="number" name="woda" id="napoj-woda" min="0" max="6" step="0.05" required>
            </p>

            <button type="submit">Dodaj wypitą wodę</button>
        </form>
    </section>

    <section id="samopoczucie" class="karta">
        <h2>Samopoczucie</h2>
        <form action="dodaj.php" method="post">
            <input type="hidden" name="typ" value="samopoczucie">

            <p>
                <label for="sam-data">Data</label>
                <input type="date" name="data" id="sam-data" value="<?= date('Y-m-d') ?>" max="<?= date('Y-m-d') ?>" required>
            </p>
            <p>
                <label for="sam-godzina">Godzina</label>
                <input type="time" name="godzina" id="sam-godzina" value="<?= date('H:i') ?>" required>
            </p>

            <!-- objawy wczytuje js/slowniki.js -->
            <fieldset>
                <legend>Objawy fizyczne</legend>
                <div id="lista-fizyczne"></div>
            </fieldset>

            <fieldset>
                <legend>Objawy psychiczne</legend>
                <div id="lista-psychiczne"></div>
            </fieldset>

            <button type="submit">Dodaj samopoczucie</button>
        </form>
    </section>
</main>
<footer>
    <p>2026 Glucose Guardian, Projekt TPSI, grupa 2, IBM</p>
</footer>
</body>
</html>