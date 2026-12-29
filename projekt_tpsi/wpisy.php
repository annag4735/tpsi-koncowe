<?php
// dane dla js/wykresy.js i js/alerty.js
session_start();
header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['id'])) {
    http_response_code(401);
    echo json_encode(['blad' => 'Zaloguj się']);
    exit;
}

require 'db.php';
require 'funkcje.php';
$id = $_SESSION['id'];

$q = $db->prepare("SELECT data, AVG(wynik) AS wartosc, SUM(wynik) AS suma, COUNT(*) AS liczba FROM pomiary WHERE uzytkownik_id = ? GROUP BY data ORDER BY data");
$q->execute([$id]);
$pomiary = $q->fetchAll(PDO::FETCH_ASSOC);

$q = $db->prepare("SELECT data, SUM(kcal) AS wartosc FROM posilki WHERE uzytkownik_id = ? GROUP BY data ORDER BY data");
$q->execute([$id]);
$posilki = $q->fetchAll(PDO::FETCH_ASSOC);

$q = $db->prepare("SELECT data, SUM(woda) AS wartosc FROM napoje WHERE uzytkownik_id = ? GROUP BY data ORDER BY data");
$q->execute([$id]);
$napoje = $q->fetchAll(PDO::FETCH_ASSOC);

$q = $db->prepare("SELECT * FROM samopoczucie WHERE uzytkownik_id = ?");
$q->execute([$id]);
$samopoczucie = $q->fetchAll(PDO::FETCH_ASSOC);

echo json_encode([
    'pomiary' => $pomiary,
    'posilki' => $posilki,
    'napoje' => $napoje,
    'samopoczucie' => $samopoczucie,
    'normy' => $normy,
    'objawy' => json_decode(file_get_contents('dane/objawy.json'), true)
]);
