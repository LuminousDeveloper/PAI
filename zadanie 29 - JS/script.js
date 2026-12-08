document.getElementById("dodaj").addEventListener("click", function() {
    let input = document.getElementById("zadanie");
    let tekst = input.value;

    if (tekst.trim() === ""){
        return;
    }

    let li = document.createElement("li");
    let span = document.createElement("span");
    span.textContent = tekst;

    span.addEventListener("click", function(){
        if (span.style.textDecoration === "line-through") {
            span.style.textDecoration = "none";
        } else {
            span.style.textDecoration = "line-through";
        }
    });

    let usun = document.createElement("button");
    usun.textContent = "Usuń";

    usun.addEventListener("click", function(){
        li.remove();
    });

    li.appendChild(span);
    li.appendChild(usun);
    document.getElementById("zadania").appendChild(li);
});