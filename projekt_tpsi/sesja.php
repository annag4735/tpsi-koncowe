<?php
// dla stron, które widzi tylko zalogowany użytkownik
session_start();

if (!isset($_SESSION['id'])) {
    header('Location: profil.php');
    exit;
}
