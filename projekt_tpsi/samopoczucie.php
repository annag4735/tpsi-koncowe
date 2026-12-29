<?php
require 'sesja.php';
require 'db.php';

$q = $db->prepare("SELECT * FROM samopoczucie WHERE uzytkownik_id = ? ORDER BY data DESC, godzina DESC");
$q->execute([$_SESSION['id']]);
$wpisy = $q->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Samopoczucie- Glucose Guardian</title>
    <link rel="stylesheet" href="style.css?v=6">
    <link rel="icon" type="image/x-icon" href="images/favicon.ico">
    <script src="js/alerty.js?v=6" defer></script>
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
                <li><a href="samopoczucie.php" class="aktywna">Samopoczucie</a></li>
            </ul>
        </li>
        <li><a href="poradnik.php">Poradnik</a></li>
        <li><a href="profil.php">Profil pacjenta</a></li>
    </ul>
</nav>
    
    <main>
        <section class="naglowek-strony">
            <p>Statystyki</p>
            <h1>Samopoczucie</h1>
            <a href="dodaj.php#samopoczucie" class="przycisk">Dodaj samopoczucie</a>
        </section>

        <aside class="uwagi" aria-label="Alerty">
            <h2>Alerty</h2>
            <div class="uwaga" id="alert-objawy" role="status">
                <p id="alert-tekst"></p>
            </div>
        </aside>

        <section class="karta">
            <div class="tabela-kontener">
                <table class="tabela">
                    <caption>Historia samopoczucia</caption>
                    <thead>
                        <tr>
                            <th>Data</th>
                            <th>Godzina</th>
                            <th>Objawy fizyczne</th>
                            <th>Objawy psychiczne</th>
                        </tr>
                    </thead>
                    <tbody id="tabela-samopoczucie">
                        <?php foreach ($wpisy as $w): ?>
                            <tr>
                                <td><?= $w['data'] ?></td>
                                <td><?= $w['godzina'] ?></td>
                                <td><?= htmlspecialchars($w['objawy_fizyczne']) ?></td>
                                <td><?= htmlspecialchars($w['objawy_psychiczne']) ?></td>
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