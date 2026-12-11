//couleur des pastilles selon data-couleur
let arrPastilles = document.querySelectorAll("[data-couleur]");

for (let i = 0; i < arrPastilles.length; i++) {
    arrPastilles[i].style.backgroundColor = "#" + arrPastilles[i].dataset.couleur;
}