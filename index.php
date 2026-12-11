<?php

// definition var niveau

$niveau = './';


// include 

include($niveau . "inc/config.inc.php");

//messages JSON
$objMessages = json_decode(file_get_contents($niveau . "objJSONMessages.json"));

//message confirmation
$strMessage = "";
if (isset($_GET['confirme']) == true) {
    $strConfirme = $_GET['confirme'];
    if (isset($objMessages->retroactions->liste->$strConfirme) == true) {
        $strMessage = $objMessages->retroactions->liste->$strConfirme;
    }
}

//detection id_item
if (isset($_GET['id_item']) == true) {
    $strIditem = $_GET['id_item'];
} else {
    $strIditem = 0;
}

$strIdutilisateur = 1;

$strNavActif = "Accueil";

$strRequeteListes = "SELECT t_liste.id_liste, t_liste.nom_liste, t_couleur.hexadecimale, COUNT(t_item.id_item) AS nb_items
                     FROM t_liste
                     INNER JOIN t_couleur ON t_liste.id_couleur = t_couleur.id_couleur
                     LEFT JOIN t_item ON t_item.id_liste = t_liste.id_liste
                     WHERE t_liste.id_utilisateur = :id_utilisateur
                     GROUP BY t_liste.id_liste, t_liste.nom_liste, t_couleur.hexadecimale
                     ORDER BY t_liste.nom_liste";

$pdosListes = $pdoConnexion->prepare($strRequeteListes);
$pdosListes->bindValue(':id_utilisateur', $strIdutilisateur, PDO::PARAM_INT);
$pdosListes->execute();

$arrListes = array();
while ($ligne = $pdosListes->fetch(PDO::FETCH_ASSOC)) {
    $arrListes[] = $ligne;
}
$pdosListes->closeCursor();


//suppression liste
if (isset($_GET['btn_supprimer']) == true) {
    $intIdListe = $_GET['id_liste'];

    //suppression items de la liste
    $strRequete = "DELETE FROM t_item
                   WHERE id_liste = :id_liste
                   AND id_liste IN (SELECT id_liste FROM t_liste WHERE id_utilisateur = :id_utilisateur)";
    $pdosResultat = $pdoConnexion->prepare($strRequete);
    $pdosResultat->bindValue(':id_liste', $intIdListe, PDO::PARAM_INT);
    $pdosResultat->bindValue(':id_utilisateur', $strIdutilisateur, PDO::PARAM_INT);
    $pdosResultat->execute();
    $pdosResultat->closeCursor();

    //suppression liste
    $strRequete = "DELETE FROM t_liste WHERE id_liste = :id_liste AND id_utilisateur = :id_utilisateur";
    $pdosResultat = $pdoConnexion->prepare($strRequete);
    $pdosResultat->bindValue(':id_liste', $intIdListe, PDO::PARAM_INT);
    $pdosResultat->bindValue(':id_utilisateur', $strIdutilisateur, PDO::PARAM_INT);
    $pdosResultat->execute();
    $pdosResultat->closeCursor();

    header('Location: index.php');
    exit();
}


?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <link rel="stylesheet" href="<?php echo $niveau; ?>assets/css/style.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil</title>
</head>

<body class="body">
        <?php include($niveau . "inc/fragments/header.inc.php"); ?>
    <main class="main">
        <h1 class="main__title">Accueil</h1>
        <?php
        //message confirmation
        if ($strMessage != "") {
            echo "<p class='message-confirmation'>" . $strMessage . "</p>";
        }
        ?>
        <h2 class="main__subtitle">Vos items à échéances</h2>
        <?php
        // Nombre d'échéances à afficher
        $intNbEcheances = 5;

        $strRequeteEcheances = "SELECT t_item.item, t_item.echeance, t_liste.id_liste, t_couleur.hexadecimale
                        FROM t_item
                        INNER JOIN t_liste ON t_item.id_liste = t_liste.id_liste
                        INNER JOIN t_couleur ON t_liste.id_couleur = t_couleur.id_couleur
                        WHERE t_liste.id_utilisateur = :id_utilisateur
                        AND t_item.echeance IS NOT NULL
                        AND t_item.est_complete = 0
        ORDER BY t_item.echeance ASC
                        LIMIT :limite";

        $pdosEcheances = $pdoConnexion->prepare($strRequeteEcheances);
        $pdosEcheances->bindValue(':id_utilisateur', $strIdutilisateur, PDO::PARAM_INT);
        $pdosEcheances->bindValue(':limite', $intNbEcheances, PDO::PARAM_INT);
        $pdosEcheances->execute();

        $arrEcheances = $pdosEcheances->fetchAll(PDO::FETCH_ASSOC);

        $pdosEcheances->closeCursor();
        ?>

        <ul class="echeances">
            <?php
            foreach ($arrEcheances as $item) {
                $couleur = ltrim($item['hexadecimale'], '#');
                $date = substr($item['echeance'], 0, 10);

                echo "<li class='echeances__item'>";
                echo "<a class='echeances__lien' href='consulterListe.php?id_liste=" . $item['id_liste'] . "'>";
                echo "<span class='echeances__pastille' style='background-color: #" . $couleur . ";'></span>";
                echo "<span class='echeances__nom'>" . $item['item'] . "</span>";
                echo "<span class='echeances__date'>" . $date . "</span>";
                echo "<svg class='echeances__icone' viewBox='0 0 24 24' fill='currentColor' aria-hidden='true'><path d='M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 11h-4V7h2v4h2v2z'/></svg>";
                echo "</a>";
                echo "</li>";
            }
            ?>

        </ul>

        <div class="listes-section__entete">
            <h2 class="main__subtitle listes__title">Toutes vos listes</h2>
            <a class="main__button" href="ajouterListe.php">Ajouter une liste</a>
        </div>

        <ul class="listes">
            <?php
            foreach ($arrListes as $liste) {
                $strCouleur = ltrim($liste['hexadecimale'], '#');
                $intNbItems = $liste['nb_items'];
                $strMotItem = "item";

                if ($intNbItems > 1) {
                    $strMotItem = "items";
                }

                echo "<li class='listes__item'>";

                echo "<a class='listes__lien' href='consulterListe.php?id_liste=" . htmlspecialchars($liste['id_liste']) . "'>";

                echo "<span class='listes__pastille' style='background-color: #" . htmlspecialchars($strCouleur) . ";'></span>";

                echo "<span class='listes__nom'>" . htmlspecialchars($liste['nom_liste']) . "</span>";

                echo "<span class='listes__nb-items'>" . $intNbItems . " " . $strMotItem . "</span>";

                echo "</a>";

                echo "<div class='listes__actions'>";

                echo "<a class='listes__action' href='modifierListe.php?id_liste=" . htmlspecialchars($liste['id_liste']) . "' title='Modifier la liste'>";
            ?>
                <svg viewBox="0 0 24 24" fill="currentColor">
                    <path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04a1 1 0 0 0 0-1.41l-2.34-2.34a1 1 0 0 0-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z" />
                </svg>
                <?php
                echo "</a>";

                echo "<button type='button' class='listes__action btn-ouvrir-modale' data-id-liste='" . htmlspecialchars($liste['id_liste']) . "' data-nom-liste='" . htmlspecialchars($liste['nom_liste']) . "' title='Supprimer la liste'>";
                ?>
                <svg viewBox="0 0 24 24" fill="currentColor">
                    <path d="M6 19c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2V7H6v12zM19 4h-3.5l-1-1h-5l-1 1H5v2h14V4z" />
                </svg>
            <?php
                echo "</button>";

                echo "</div>";

                echo "</li>";
            }

            if (count($arrListes) == 0) {
                echo "<li>Vous n'avez pas encore de liste.</li>";
            }
            ?>
        </ul>
    </main>


    <!-- fenetre modale de suppression -->
    <dialog id="modaleSuppression" class="modale">
        <p id="texteModale" class="modale__texte">Confirmer la suppression de cette liste et de ses items ?</p>

        <form action="index.php" method="get" class="modale__form">
            <input type="hidden" name="id_liste" id="inputIdListe" value="">

            <button type="submit" name="btn_supprimer" value="1" class="modale__bouton modale__bouton--confirmer">Confirmer</button>

            <button type="button" id="btnAnnulerModale" class="modale__bouton">Annuler</button>
        </form>
    </dialog>
    <?php include($niveau . "inc/fragments/footer.inc.php"); ?>


    <script src="<?php echo $niveau; ?>assets/script/script.js"></script>
    <script src="<?php echo $niveau; ?>assets/script/couleurs.js"></script>
</body>

</html>