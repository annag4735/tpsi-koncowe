<?php
session_start();
require 'db.php';

$blad = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $q = $db->prepare("SELECT * FROM uzytkownicy WHERE nazwa = ?");
    $q->execute([trim($_POST['nazwa'] ?? '')]);
    $konta = $q->fetchAll(PDO::FETCH_ASSOC);

    if ($konta && password_verify($_POST['haslo'] ?? '', $konta[0]['haslo'])) {
        session_regenerate_id(true);
        $_SESSION['id'] = $konta[0]['id'];
        header('Location: index.php');
        exit;
    } else {
        $blad = 'Niepoprawna nazwa lub hasło';
    }
}

// dane konta do wyświetlenia w profilu
$uzytkownik = null;
if (isset($_SESSION['id'])) {
    $q = $db->prepare("SELECT * FROM uzytkownicy WHERE id = ?");
    $q->execute([$_SESSION['id']]);
    $konta = $q->fetchAll(PDO::FETCH_ASSOC);
    $uzytkownik = $konta[0] ?? null;
}
