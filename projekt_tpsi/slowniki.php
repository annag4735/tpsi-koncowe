<?php
header('Content-Type: application/json; charset=utf-8');
$objawy = json_decode(file_get_contents('dane/objawy.json'), true);
$normy  = json_decode(file_get_contents('dane/normy.json'), true);
echo json_encode(['objawy' => $objawy, 'normy' => $normy]);