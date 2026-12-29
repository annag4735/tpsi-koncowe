<?php require 'logowanie.php'; ?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil pacjenta - Glucose Guardian</title>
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
            <h1>Profil pacjenta</h1>
        </section>

        <?php if ($uzytkownik): ?>
            <section class="karta">
                <h2>Twoje konto</h2>
                <p>Nazwa użytkownika: <strong><?= htmlspecialchars($uzytkownik['nazwa']) ?></strong></p>
                <p>E-mail: <strong><?= htmlspecialchars($uzytkownik['email']) ?></strong></p>
                <p>Konto założone: <strong><?= $uzytkownik['data_utworzenia'] ?></strong></p>
                <a href="wyloguj.php" class="przycisk">Wyloguj się</a>
            </section>
        <?php else: ?>
            <?php if ($blad !== ''): ?>
                <p class="uwaga uwaga-alarm"><?= $blad ?></p>
            <?php endif; ?>

            <section class="karta">
                <h2>Zaloguj się</h2>
                <form action="profil.php" method="post">
                    <p>
                        <label for="nazwa">Nazwa użytkownika</label>
                        <input type="text" name="nazwa" id="nazwa" required>
                    </p>
                    <p>
                        <label for="haslo">Hasło</label>
                        <input type="password" name="haslo" id="haslo" required>
                    </p>
                    <button type="submit">Zaloguj się</button>
                </form>
                <p>Nie masz konta? <a href="rejestracja.php">Zarejestruj się</a></p>
            </section>
        <?php endif; ?>
    </main>
    <footer>
        <p> 2026 Glucose Guardian, Projekt TPSI, grupa 2, IBM</p>
    </footer>
</body>
</html>
