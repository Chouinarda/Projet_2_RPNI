//variables modale
let dialog = document.getElementById('modaleSuppression');
let texteModale = document.getElementById('texteModale');
let inputIdListe = document.getElementById('inputIdListe');
let btnAnnuler = document.getElementById('btnAnnulerModale');
let boutonsSupprimer = document.querySelectorAll('.btn-ouvrir-modale');

let boutonDeclencheur = null;

//ecouteurs d'evenements
for (let i = 0; i < boutonsSupprimer.length; i++) {
    boutonsSupprimer[i].addEventListener('click', ouvrirModale);
}

btnAnnuler.addEventListener('click', fermerModale);
dialog.addEventListener('click', clicExterieur);
dialog.addEventListener('close', restituerFocus);

//ouvrir la modale
function ouvrirModale() {
    boutonDeclencheur = this;
    let idListe = this.dataset.idListe;
    let nomListe = this.dataset.nomListe;

    inputIdListe.value = idListe;
    texteModale.textContent = 'Confirmer la suppression de la liste « ' + nomListe + ' » et de ses items ?';
    dialog.showModal();
    btnAnnuler.focus();
}

//fermer via le bouton annuler
function fermerModale() {
    dialog.close();
}

//fermer en cliquant sur l'arriere-plan
function clicExterieur(event) {
    if (event.target == dialog) {
        dialog.close();
    }
}

//replacer le focus sur le bouton d'origine
function restituerFocus() {
    if (boutonDeclencheur && document.body.contains(boutonDeclencheur)) {
        boutonDeclencheur.focus();
    }
}