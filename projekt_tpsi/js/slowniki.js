// js/slowniki.js
// Wczytuje listę objawów z dane/objawy.json (przez slowniki.php)
// i robi z niej pola do zaznaczenia w formularzu samopoczucia

async function wczytajSlowniki() {
  const odp = await fetch('slowniki.php');
  if (!odp.ok) {
    console.error('Błąd wczytywania słowników: ' + odp.status);
    return;
  }
  const dane = await odp.json();

  zbudujListe('lista-fizyczne', 'objawy_fizyczne[]', dane.objawy.fizyczne);
  zbudujListe('lista-psychiczne', 'objawy_psychiczne[]', dane.objawy.psychiczne);
}

// robi z listy objawów pola do zaznaczenia (checkbox)
function zbudujListe(idKontenera, nazwaPola, objawy) {
  const kontener = document.getElementById(idKontenera);
  if (!kontener) return; // na tej stronie nie ma tej listy

  objawy.forEach(objaw => {
    const etykieta = document.createElement('label');
    const pole = document.createElement('input');
    pole.type = 'checkbox';
    pole.name = nazwaPola;
    pole.value = objaw.nazwa;
    etykieta.appendChild(pole);
    etykieta.append(' ' + objaw.nazwa);
    kontener.appendChild(etykieta);
    kontener.appendChild(document.createElement('br'));
  });
}

wczytajSlowniki();