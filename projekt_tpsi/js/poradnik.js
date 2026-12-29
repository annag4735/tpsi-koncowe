function pokaz(id) {
    var odp = document.getElementById(id);

    if (odp.style.display === 'block') {
        odp.style.display = 'none';
    } else {
        odp.style.display = 'block';
    }
}
