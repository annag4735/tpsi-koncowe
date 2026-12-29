<?php
date_default_timezone_set('Europe/Warsaw');

$db = new PDO('sqlite:' . __DIR__ . '/baza.db');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// tabele tworzą się przy pierwszym uruchomieniu
$db->query("CREATE TABLE IF NOT EXISTS uzytkownicy (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nazwa TEXT UNIQUE,
    email TEXT UNIQUE,
    haslo TEXT,
    data_utworzenia TEXT
)");
$db->query("CREATE TABLE IF NOT EXISTS pomiary (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    data TEXT,
    godzina TEXT,
    wynik INTEGER,
    okolicznosci TEXT,
    uzytkownik_id INTEGER
)");
$db->query("CREATE TABLE IF NOT EXISTS posilki (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    data TEXT,
    godzina TEXT,
    kcal INTEGER,
    weglowodany REAL,
    bialko REAL,
    tluszcze REAL,
    uzytkownik_id INTEGER
)");
$db->query("CREATE TABLE IF NOT EXISTS napoje (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    data TEXT,
    godzina TEXT,
    woda REAL,
    uzytkownik_id INTEGER
)");
$db->query("CREATE TABLE IF NOT EXISTS samopoczucie (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    data TEXT,
    godzina TEXT,
    objawy_fizyczne TEXT,
    objawy_psychiczne TEXT,
    uzytkownik_id INTEGER
)");
