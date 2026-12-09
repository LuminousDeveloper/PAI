document.getElementById("wyslij").addEventListener("click", function () {
    const imie = document.getElementById("imie").value;
    const nazwisko = document.getElementById("nazwisko").value;
    const email = document.getElementById("email").value;
    const usluga = document.getElementById("usluga").value;
    const regulamin = document.getElementById("regulamin").checked;
    const komunikat = document.getElementById("komunikat");

    if (!regulamin) {
        komunikat.textContent = "Musisz zaakceptować regulamin";
        komunikat.style.color = "red";
    } else {
        komunikat.innerHTML = imie + " " + nazwisko.toUpperCase() + "<br>" +
            email.toLowerCase() + "<br>" +
            "Usługa: " + usluga;
        komunikat.style.color = "black";
    }
});
