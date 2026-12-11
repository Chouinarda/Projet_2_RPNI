//validation formulaire
let formListe = document.getElementById("formListe");
let objMessages = JSON.parse(formListe.dataset.messages);

formListe.addEventListener("submit", function (event) {
    let strNom = document.getElementById("nom_liste").value.trim();
    let regexNom = /^[a-zA-ZÀ-ÿ0-9 '\-#]{1,25}$/;
    let blnValide = true;

    document.getElementById("erreur_nom").textContent = "";
    document.getElementById("erreur_couleur").textContent = "";

    //validation nom
    if (strNom == "") {
        document.getElementById("erreur_nom").textContent = objMessages.nom_liste.erreurs.vide;
        blnValide = false;
    } else if (regexNom.test(strNom) == false) {
        document.getElementById("erreur_nom").textContent = objMessages.nom_liste.erreurs.motif;
        blnValide = false;
    }

    //validation couleur
    if (document.querySelector('input[name="couleurs"]:checked') == null) {
        document.getElementById("erreur_couleur").textContent = objMessages.couleurs.erreurs.vide;
        blnValide = false;
    }

    if (blnValide == false) {
        event.preventDefault();
    }
});