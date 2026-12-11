<?php

//definition niveau

$niveau = './';

//include config

include($niveau . "inc/config.inc.php");

//utilisateur connecte
$strIdutilisateur = 1;

//lien actif du header
$strNavActif = "";

//messages JSON
$objMessages = json_decode(file_get_contents($niveau . "objJSONMessages.json"));

$strCodeOperation = "";

$strIdListe = 0;

$strCodeErreur = "00000";

$strMessage = "";

$arrListe = array();

$arrErreurs = array();

//recuperation id liste
if (isset($_GET['id_liste']) == true) {
    $strIdListe = $_GET['id_liste'];
}

switch (true) {
    case isset($_GET['btn_modifier']):
        $strCodeOperation = "modifier";
        break;
    default:
        $strCodeOperation = "afficher";
}

if ($strCodeOperation == "afficher") {
    //requete liste a modifier
    $strRequete = "SELECT id_liste AS id, nom_liste AS nom, id_couleur AS couleur_id FROM t_liste WHERE id_liste = :id_liste AND id_utilisateur = :id_utilisateur";

    $pdosResultat = $pdoConnexion->prepare($strRequete);
    $pdosResultat->bindValue(':id_liste', $strIdListe, PDO::PARAM_INT);
    $pdosResultat->bindValue(':id_utilisateur', $strIdutilisateur, PDO::PARAM_INT);
    $pdosResultat->execute();

    $arrListe = array();
    while ($ligne = $pdosResultat->fetch(PDO::FETCH_ASSOC)) {
        $arrListe = $ligne;
    }
    $pdosResultat->closeCursor();
}

if ($strCodeOperation == "modifier") {
    $arrListe['id'] = $strIdListe;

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

    //validation nom (max 25 caracteres)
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
        //requete modification liste
        $strRequete = "UPDATE t_liste SET nom_liste = :nom, id_couleur = :id_couleur WHERE id_liste = :id_liste AND id_utilisateur = :id_utilisateur";

        try {
            $pdosResultat = $pdoConnexion->prepare($strRequete);
            $pdosResultat->bindValue(':nom', $arrListe['nom'], PDO::PARAM_STR);
            $pdosResultat->bindValue(':id_couleur', $arrListe['couleur_id'], PDO::PARAM_INT);
            $pdosResultat->bindValue(':id_liste', $arrListe['id'], PDO::PARAM_INT);
            $pdosResultat->bindValue(':id_utilisateur', $strIdutilisateur, PDO::PARAM_INT);
            $pdosResultat->execute();
            $pdosResultat->closeCursor();
        } catch (PDOException $e) {
            $strCodeErreur = $e->getCode();
        }

        if ($strCodeErreur == "00000") {
            header('Location: index.php?confirme=modifier');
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
    <title>Éditer une liste</title>
    <?php
    echo "<link rel='stylesheet' href='" . $niveau . "assets/css/style.css'>";
    ?>
</head>

<body class="body">
    <?php include($niveau . "inc/fragments/header.inc.php"); ?>

    <main class="main">
        <h1 class="main__title">Éditer une liste</h1>

        <?php
        if ($strMessage != "") {
            echo "<p class='message-erreur'>" . $strMessage . "</p>";
        }

        $strMessagesJson = json_encode($objMessages);
        echo "<form class='formulaire' id='formListe' action='?' method='GET' data-messages='" . $strMessagesJson . "' novalidate>";
        echo "<input type='hidden' name='id_liste' value='" . $arrListe['id'] . "'>";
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
                <legend class="formulaire__titre-section">Couleur de la liste</legend>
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
                <input class="formulaire__bouton" type="submit" name="btn_modifier" value="Enregistrer">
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