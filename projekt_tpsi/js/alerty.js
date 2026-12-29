// alert na stronie Samopoczucie, gdy w ciągu 24 h było dużo niepokojących objawów

async function sprawdzObjawy() {
  const odp = await fetch('wpisy.php');
  const dane = await odp.json();
  const godziny = dane.normy.samopoczucie.okresGodzin;
  const prog = dane.normy.samopoczucie.progAlertu;

  // objawy zapisane w tym czasie
  let zapisane = [];
  for (let s of dane.samopoczucie) {
    const roznica = new Date() - new Date(s.data + 'T' + s.godzina);
    if (roznica < godziny * 60 * 60 * 1000) {
      zapisane = zapisane.concat(s.objawy_fizyczne.split(', '));
      zapisane = zapisane.concat(s.objawy_psychiczne.split(', '));
    }
  }

  // które z nich są niepokojące
  const wszystkie = dane.objawy.fizyczne.concat(dane.objawy.psychiczne);
  const niepokojace = [];
  for (let o of wszystkie) {
    if (o.niepokojacy && zapisane.includes(o.nazwa)) {
      niepokojace.push(o.nazwa);
    }
  }

  const alert = document.getElementById('alert-objawy');
  const tekst = document.getElementById('alert-tekst');
  if (niepokojace.length >= prog) {
    alert.className = 'uwaga uwaga-alarm';
    tekst.textContent = 'Dużo niepokojących objawów: ' + niepokojace.join(', ') + '. Zmierz glukozę. Jeśli objawy nie mijają, skontaktuj się z lekarzem.';
  } else if (niepokojace.length > 0) {
    alert.className = 'uwaga uwaga-ostrzezenie';
    tekst.textContent = 'Zapisane objawy: ' + niepokojace.join(', ') + '. Jeśli nie mijają, zmierz glukozę.';
  } else {
    alert.className = 'uwaga uwaga-ok';
    tekst.textContent = 'Brak niepokojących objawów.';
  }
}

sprawdzObjawy();
