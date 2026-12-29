<?php
session_start();
require 'db.php';

$nazwa = trim($_POST['nazwa'] ?? '');
$email = trim($_POST['email'] ?? '');
$haslo = $_POST['haslo'] ?? '';
$haslo2 = $_POST['haslo2'] ?? '';
$bledy = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($nazwa === '') {
        $bledy[] = 'Podaj nazwę użytkownika';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $bledy[] = 'Niepoprawny e-mail';
    }
    if ($haslo === '') {
        $bledy[] = 'Podaj hasło';
    }
    if ($haslo !== $haslo2) {
        $bledy[] = 'Hasła nie są takie same';
    }

    $q = $db->prepare("SELECT * FROM uzytkownicy WHERE nazwa = ? OR email = ?");
    $q->execute([$nazwa, $email]);
    if ($q->fetchAll(PDO::FETCH_ASSOC)) {
        $bledy[] = 'Taka nazwa lub e-mail już istnieje';
    }

    if (!$bledy) {
        $q = $db->prepare("INSERT INTO uzytkownicy (nazwa, email, haslo, data_utworzenia) VALUES (?, ?, ?, ?)");
        $q->execute([$nazwa, $email, password_hash($haslo, PASSWORD_DEFAULT), date('Y-m-d')]);
        header('Location: profil.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rejestracja - Glucose Guardian</title>
    <link rel="stylesheet" href="style.css?v=6">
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
        <li><a href="profil.php" class="aktywna">Profil pacjenta</a></li>
    </ul>
</nav>
    
    <main>
        <section class="naglowek-strony">
            <h1>Rejestracja</h1>
        </section>

        <?php foreach ($bledy as $b): ?>
            <p class="uwaga uwaga-alarm"><?= $b ?></p>
        <?php endforeach; ?>

        <section class="karta">
            <h2>Załóż konto</h2>
            <form action="rejestracja.php" method="post">
                <p>
                    <label for="nazwa">Nazwa użytkownika</label>
                    <input type="text" name="nazwa" id="nazwa" value="<?= htmlspecialchars($nazwa) ?>" required>
                </p>
                <p>
                    <label for="email">E-mail</label>
                    <input type="email" name="email" id="email" value="<?= htmlspecialchars($email) ?>" required>
                </p>
                <p>
                    <label for="haslo">Hasło (min. 8 znaków)</label>
                    <input type="password" name="haslo" id="haslo" minlength="8" required>
                </p>
                <p>
                    <label for="haslo2">Powtórz hasło</label>
                    <input type="password" name="haslo2" id="haslo2" minlength="8" required>
                </p>
                <button type="submit">Zarejestruj się</button>
            </form>
            <p>Masz już konto? <a href="profil.php">Zaloguj się</a></p>
        </section>
    </main>
    <footer>
        <p> 2026 Glucose Guardian, Projekt TPSI, grupa 2, IBM</p>
    </footer>
</body>
</html>
