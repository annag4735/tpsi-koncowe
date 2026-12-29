<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Poradnik - Glucose Guardian</title>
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
            <li><a href="poradnik.php" class="aktywna">Poradnik</a></li>
            <li><a href="profil.php">Profil pacjenta</a></li>
        </ul>
    </nav>

    <main>
        <section class="naglowek-strony">
            <h1>Poradnik</h1>
            <p>Kliknij pytanie, aby zobaczyć odpowiedź</p>
        </section>

        <section class="poradnik" aria-label="Pytania i odpowiedzi">

            <div class="pytanie">
                <h2><button type="button" class="pytanie-przycisk" onclick="pokaz('odp-1')">Jak zrobić poprawny pomiar glukozy?</button></h2>
                <div class="odpowiedz" id="odp-1">
                    <p>Umyj ręce ciepłą wodą z mydłem i dokładnie je osusz. Resztki jedzenia, np. owoców, na palcach mogą zawyżyć wynik. Nakłuj boczną część opuszki palca, nie środek, bo tak mniej boli. Nie ściskaj mocno palca, żeby wycisnąć krew. Wynik zapisz razem z godziną i informacją, czy był na czczo, przed posiłkiem czy po posiłku.</p>
                </div>
            </div>

            <div class="pytanie">
                <h2><button type="button" class="pytanie-przycisk" onclick="pokaz('odp-2')">Czym różni się cukrzyca typu 1 od typu 2?</button></h2>
                <div class="odpowiedz" id="odp-2">
                    <p>W cukrzycy typu 1 organizm sam niszczy komórki trzustki, które produkują insulinę. Insuliny brakuje, więc od początku trzeba ją podawać. Najczęściej zaczyna się u dzieci i młodych osób. W cukrzycy typu 2 insulina jest produkowana, ale organizm słabiej na nią reaguje. Ten typ często wiąże się z nadwagą i małą ilością ruchu. Leczy się go dietą, aktywnością fizyczną i lekami, a czasem też insuliną.</p>
                </div>
            </div>

            <div class="pytanie">
                <h2><button type="button" class="pytanie-przycisk" onclick="pokaz('odp-3')">Jak przygotować się do wizyty diabetologicznej?</button></h2>
                <div class="odpowiedz" id="odp-3">
                    <p>Weź ze sobą zapisane pomiary glukozy z ostatnich tygodni (np. z zakładki Pomiary glukozy), glukometr, listę leków, które przyjmujesz, i najnowsze wyniki badań, np. HbA1c. Zapisz wcześniej pytania do lekarza i objawy, które cię niepokoiły, żeby niczego nie zapomnieć.</p>
                </div>
            </div>

            <div class="pytanie">
                <h2><button type="button" class="pytanie-przycisk" onclick="pokaz('odp-4')">Jak przygotować zbilansowany posiłek?</button></h2>
                <div class="odpowiedz" id="odp-4">
                    <p>Pomocna jest zasada talerza: połowa talerza to warzywa, jedna czwarta to białko (np. ryba, chude mięso, jajka, rośliny strączkowe), a jedna czwarta to węglowodany złożone (np. kasza, brązowy ryż, pieczywo pełnoziarniste). Ogranicz słodycze i słodzone napoje, a do picia wybieraj wodę.</p>
                </div>
            </div>

            <div class="pytanie">
                <h2><button type="button" class="pytanie-przycisk" onclick="pokaz('odp-5')">Jakich objawów nie bagatelizować?</button></h2>
                <div class="odpowiedz" id="odp-5">
                    <p>Za niski cukier daje drżenie rąk, poty, kołatanie serca, silny głód i trudności z koncentracją. Wtedy zmierz glukozę i zjedz coś słodkiego, np. wypij sok. Za wysoki cukier daje wzmożone pragnienie, częste oddawanie moczu, zmęczenie i nudności. Jeśli objawy nie mijają, skontaktuj się z lekarzem. Przy utracie przytomności dzwoń pod numer 112.</p>
                </div>
            </div>

        </section>

        <section class="pomoc">
            <h2>Potrzebujesz pomocy?</h2>
            <p>Jeśli objawy się nasilają, skontaktuj się z lekarzem. W nagłym przypadku dzwoń pod numer alarmowy 112.</p>
            <p>Informacje w poradniku mają charakter ogólny i nie zastępują porady lekarza.</p>
        </section>
    </main>
    <footer>
        <p> 2026 Glucose Guardian, Projekt TPSI, grupa 2, IBM</p>
    </footer>

    <script src="js/poradnik.js?v=6"></script>
</body>
</html>