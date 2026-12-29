<?php
$normy = json_decode(file_get_contents('dane/normy.json'), true);

function status($wynik, $okolicznosci, $normy)
{
    $n = $normy['statusGlukozy'];
    if ($okolicznosci === 'na_czczo') {
        $max = $n['naCzczo']['normaDo'];
    } else {
        $max = $n['poJedzeniu']['normaDo'];
    }

    if ($wynik < $n['naCzczo']['normaOd']) {
        return 'za niski';
    } elseif ($wynik > $max) {
        return 'podwyższony';
    }
    return 'w normie';
}

function opis($okolicznosci)
{
    if ($okolicznosci === 'na_czczo') {
        return 'na czczo';
    }
    return 'po posiłku';
}

// najnowszy pomiar użytkownika
function ostatniPomiar($db, $id)
{
    $q = $db->prepare("SELECT * FROM pomiary WHERE uzytkownik_id = ? ORDER BY data DESC, godzina DESC LIMIT 1");
    $q->execute([$id]);
    $wynik = $q->fetchAll(PDO::FETCH_ASSOC);
    return $wynik[0] ?? null;
}

// ile dzisiaj kcal i ile wody
function kcalDzis($db, $id)
{
    $q = $db->prepare("SELECT SUM(kcal) AS suma FROM posilki WHERE uzytkownik_id = ? AND data = ?");
    $q->execute([$id, date('Y-m-d')]);
    $wynik = $q->fetchAll(PDO::FETCH_ASSOC);
    return $wynik[0]['suma'] ?? 0;
}

function wodaDzis($db, $id)
{
    $q = $db->prepare("SELECT SUM(woda) AS suma FROM napoje WHERE uzytkownik_id = ? AND data = ?");
    $q->execute([$id, date('Y-m-d')]);
    $wynik = $q->fetchAll(PDO::FETCH_ASSOC);
    return $wynik[0]['suma'] ?? 0;
}

// zamienia zaznaczone objawy na jeden tekst: "poty, nudności"
function polacz($lista)
{
    $tekst = '';
    foreach ($lista as $x) {
        if ($tekst !== '') {
            $tekst = $tekst . ', ';
        }
        $tekst = $tekst . $x;
    }
    return $tekst;
}
