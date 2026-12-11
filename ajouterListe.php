<?php

//definition var. niveau

$niveau = './';

//Inclusion du fichier de config.

include($niveau . "inc/config.inc.php");

$strIdutilisateur = 1;

$strNavActif = "";

//messages JSON
$objMessages = json_decode(file_get_contents($niveau . "objJSONMessages.json"));

$strCodeOperation = "";

$strCodeErreur = "00000";

$strMessage = "";

$arrListe = array();

$arrErreurs = array();

switch (true) {
    case isset($_GET['btn_ajouter']):
        $strCodeOperation = "ajouter";
        break;
    default:
        $strCodeOperation = "nouveau";
}

if ($strCodeOperation == "nouveau") {
    $arrListe['nom'] = "";
    $arrListe['couleur_id'] = 0;
}

if ($strCodeOperation == "ajouter") {
    //recuperation nom liste
    if (isset($_GET['nom_liste']) == true) {
        $arrListe['nom'] = trim($_GET['nom_liste']);
    } else {
        $arrListe['nom'] = "";
    }

    if (isset($_GET['couleurs']) == true) {
        $arrListe['couleur_id'] = $_GET['couleurs'];
    } else {
        $arrListe['couleur_id'] = 0;
    }

    //validation nom
    if ($arrListe['nom'] == "") {
        $arrErreurs['nom_liste'] = $objMessages->nom_liste->erreurs->vide;
    } elseif (preg_match("/^[a-zA-ZÀ-ÿ0-9 '\-#]{1,25}$/u", $arrListe['nom']) == false) {
        $arrErreurs['nom_liste'] = $objMessages->nom_liste->erreurs->motif;
    }

    //validation couleur
    if ($arrListe['couleur_id'] == 0) {
        $arrErreurs['couleurs'] = $objMessages->couleurs->erreurs->vide;
    }

if (count($arrErreurs) == 0) {
        //requete ajout liste
        $strRequete = "INSERT INTO t_liste (nom_liste, id_couleur, id_utilisateur) VALUES (:nom, :id_couleur, :id_utilisateur)";

        $pdosResultat = $pdoConnexion->prepare($strRequete);
        $pdosResultat->bindValue(':nom', $arrListe['nom'], PDO::PARAM_STR);
        $pdosResultat->bindValue(':id_couleur', $arrListe['couleur_id'], PDO::PARAM_INT);
        $pdosResultat->bindValue(':id_utilisateur', $strIdutilisateur, PDO::PARAM_INT);

        $blnExecute = $pdosResultat->execute();
        if ($blnExecute == false) {
            $strCodeErreur = $pdosResultat->errorCode();
        }
        $pdosResultat->closeCursor();

        if ($strCodeErreur == "00000") {
            header('Location: index.php?confirme=ajouter');
            exit();
        }
    }
}

//requete couleurs
$strRequeteCouleur = "SELECT * FROM t_couleur ORDER BY id_couleur ASC";

$pdosResultatCouleur = $pdoConnexion->query($strRequeteCouleur);

$arrCouleur = array();
while ($ligne = $pdosResultatCouleur->fetch(PDO::FETCH_ASSOC)) {
    $arrCouleur[] = $ligne;
}

$pdosResultatCouleur->closeCursor();

//fonction checked
function ecrireChecked($valeurRadio, $nomRadio)
{
    $strCocher = "";
    global $arrListe;
    if ($valeurRadio == $arrListe[$nomRadio]) {
        $strCocher = 'checked="checked"';
    }
    return $strCocher;
}

if ($strCodeErreur != "00000") {
    $strMessage = "Une erreur est survenue!";
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter une liste</title>
    <?php
    echo "<link rel='stylesheet' href='" . $niveau . "assets/css/style.css'>";
    ?>
</head>

<body class="body">
    <?php include($niveau . "inc/fragments/header.inc.php"); ?>

    <main class="main">
        <h1 class="main__title">Ajouter une liste</h1>

        <?php
        if ($strMessage != "") {
            echo "<p class='message-erreur'>" . $strMessage . "</p>";
        }
        ?>

        <?php
        $strMessagesJson = json_encode($objMessages);
        echo "<form class='formulaire' id='formListe' action='?' method='GET' data-messages='" . $strMessagesJson . "' novalidate>";
        ?>
            <div class="formulaire__groupe">
                <?php
                echo "<label class='formulaire__label' for='nom_liste'>" . $objMessages->nom_liste->label . "</label>";
                echo "<input class='formulaire__input' type='text' id='nom_liste' name='nom_liste' maxlength='25' value='" . $arrListe['nom'] . "'>";
                echo "<p class='formulaire__erreur' id='erreur_nom'>";
                if (isset($arrErreurs['nom_liste']) == true) {
                    echo $arrErreurs['nom_liste'];
                }
                echo "</p>";
                ?>
            </div>

            <fieldset class="formulaire__couleurs">
                <legend class="formulaire__titre-section">Choisir la couleur</legend>
                <div class="couleurs">
                    <?php
                    //affichage couleurs
                    foreach ($arrCouleur as $arrUneCouleur) {
                        $strChecked = ecrireChecked($arrUneCouleur['id_couleur'], 'couleur_id');
                        $strHex = ltrim($arrUneCouleur['hexadecimale'], '#');

                        echo "<label class='couleur' title='" . $arrUneCouleur['nom_couleur_fr'] . "'>";
                        echo "<input type='radio' name='couleurs' value='" . $arrUneCouleur['id_couleur'] . "' " . $strChecked . ">";
                        echo "<span class='pastille' data-couleur='" . $strHex . "'></span>";
                        echo "</label>";
                    }
                    ?>
                </div>
                <?php
                echo "<p class='formulaire__erreur' id='erreur_couleur'>";
                if (isset($arrErreurs['couleurs']) == true) {
                    echo $arrErreurs['couleurs'];
                }
                echo "</p>";
                ?>
            </fieldset>

            <div class="formulaire__boutons">
                <a class="formulaire__annuler" href="index.php">Annuler</a>
                <input class="formulaire__bouton" type="submit" name="btn_ajouter" value="Enregistrer">
            </div>
        </form>
    </main>

    <?php include($niveau . "inc/fragments/footer.inc.php"); ?>

    <?php
    echo "<script src='" . $niveau . "assets/script/couleurs.js'></script>";
    echo "<script src='" . $niveau . "assets/script/validation.js'></script>";
    ?>
</body>

</html>