// wykresy i średnie z ostatnich 7 dni

// sprawdza czy data jest z ostatnich 7 dni
function czyTydzien(data) {
  const roznica = new Date() - new Date(data + 'T00:00');
  return roznica < 7 * 24 * 60 * 60 * 1000;
}

// sprawdza czy data jest z tego tygodnia (od poniedziałku)
function czyTenTydzien(data) {
  let dzien = new Date().getDay(); // 1 to poniedziałek, 0 to niedziela
  if (dzien === 0) {
    dzien = 7;
  }
  const roznica = new Date() - new Date(data + 'T00:00');
  return roznica < dzien * 24 * 60 * 60 * 1000;
}

function wpisz(id, tekst) {
  const element = document.getElementById(id);
  if (element) {
    element.textContent = tekst;
  }
}

// "2026-12-29" -> "29.12"
function krotkaData(data) {
  const czesci = data.split('-');
  return czesci[2] + '.' + czesci[1];
}

function rysujWykres(id, typ, lista, opis) {
  const canvas = document.getElementById(id);
  if (!canvas) return;

  new Chart(canvas, {
    type: typ,
    data: {
      labels: lista.map(w => krotkaData(w.data)),
      datasets: [{
        label: opis,
        data: lista.map(w => Number(w.wartosc)),
        borderColor: '#165198',
        backgroundColor: '#1A61B7',
        barThickness: 30 // szerokość słupków
      }]
    },
    options: {
      maintainAspectRatio: false
    }
  });
}

// średnia dzienna
function srednia(lista) {
  let suma = 0;
  for (let w of lista) {
    suma = suma + Number(w.wartosc);
  }
  return suma / lista.length;
}

function sredniaGlukoza(pomiary, normy) {
  let suma = 0;
  let liczba = 0;
  for (let p of pomiary) {
    suma = suma + Number(p.suma);
    liczba = liczba + Number(p.liczba);
  }
  if (liczba === 0 || !document.getElementById('srednia-status')) return;

  const wynik = Math.round(suma / liczba);
  wpisz('srednia-7-dni', wynik);

  const status = document.getElementById('srednia-status');
  if (wynik < normy.naCzczo.normaOd) {
    status.textContent = 'za niska';
    status.className = 'status status-uwaga';
  } else if (wynik > normy.poJedzeniu.normaDo) {
    status.textContent = 'podwyższona';
    status.className = 'status status-uwaga';
  } else {
    status.textContent = 'w normie';
  }
}

async function start() {
  const odp = await fetch('wpisy.php');
  const dane = await odp.json();

  const pomiary = dane.pomiary.filter(w => czyTydzien(w.data));
  const posilki = dane.posilki.filter(w => czyTydzien(w.data));
  const napoje = dane.napoje.filter(w => czyTydzien(w.data));

  rysujWykres('wykres-glukoza', 'line', pomiary, 'glukoza [mg/dL]');
  rysujWykres('wykres-kcal', 'bar', posilki, 'kalorie [kcal]');
  rysujWykres('wykres-woda', 'bar', napoje, 'woda [l]');

  sredniaGlukoza(pomiary, dane.normy.statusGlukozy);

  let ile = 0;
  for (let p of dane.pomiary.filter(w => czyTenTydzien(w.data))) {
    ile = ile + Number(p.liczba);
  }
  wpisz('liczba-pomiarow', ile);

  if (posilki.length > 0) {
    wpisz('srednia-kcal', Math.round(srednia(posilki)));
  }
  if (napoje.length > 0) {
    wpisz('srednia-woda', Math.round(srednia(napoje) * 10) / 10);
  }
}

start();
