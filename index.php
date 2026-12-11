<?php

// definition var niveau

$niveau = './';


// include 

include($niveau . "inc/config.inc.php");

//detection id_item
if (isset($_GET['id_item']) == true) {
    $strIditem = $_GET['id_item'];
} else {
    $strIditem = 0;
}

$strIdutilisateur = 1;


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
    <header class="header">
        <figure class="contenant__logo">
            <p class="header__logo">Todooo</p>
        </figure>
        <form action="/recherche" method="get">
            <input type="search" name="q" placeholder="Rechercher..." aria-label="Rechercher">
            <button type="submit">Rechercher</button>
        </form>

        <?php
        $strRequeteIdentifiant = "SELECT id_utilisateur, prenom, nom, courriel FROM t_utilisateur WHERE id_utilisateur = :id_utilisateur";
        $pdosResultatIdentifiant = $pdoConnexion->prepare($strRequeteIdentifiant);
        $pdosResultatIdentifiant->bindParam(':id_utilisateur', $strIdutilisateur, PDO::PARAM_INT);
        $pdosResultatIdentifiant->execute();
        $arrIdentifiant = $pdosResultatIdentifiant->fetchAll();

        echo "<p> " . $arrIdentifiant[0]["prenom"] . " " . $arrIdentifiant[0]["nom"] . "</p>";
        ?>

        <svg xmlns="http://www.w3.org/2000/svg" width="140" height="140" viewBox="0 0 24 24" fill="none" aria-hidden="true" focusable="false">
            <circle opacity="0.5" cx="12" cy="9" r="3" stroke="#1C274C" stroke-width="1.5" />
            <circle cx="12" cy="12" r="10" stroke="#1C274C" stroke-width="1.5" />
            <path opacity="0.5" d="M17.9691 20C17.81 17.1085 16.9247 15 11.9999 15C7.07521 15 6.18991 17.1085 6.03076 20" stroke="#1C274C" stroke-width="1.5" stroke-linecap="round" />
        </svg>

        <button class="header__button"> deconexion </button>

        <nav class="header__nav">
            <ul class="header__nav__list">
                <li class="header__nav__item"><a href="#">Accueil</a></li>
                <li class="header__nav__item"><a href="#">À propos</a></li>
                <li class="header__nav__item"><a href="#">Contact</a></li>
            </ul>
        </nav>
    </header>
    <main class="main">
        <h1 class="main__title">Accueil</h1>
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
                        ORDER BY t_item.echeance DESC
                        LIMIT :limite";

        $pdosEcheances = $pdoConnexion->prepare($strRequeteEcheances);
        $pdosEcheances->bindValue(':id_utilisateur', $strIdutilisateur, PDO::PARAM_INT);
        $pdosEcheances->bindValue(':limite', $intNbEcheances, PDO::PARAM_INT);
        $pdosEcheances->execute();

        $arrEcheances = $pdosEcheances->fetchAll(PDO::FETCH_ASSOC);

        $pdosEcheances->closeCursor();
        ?>

        <ul>
            <?php
            foreach ($arrEcheances as $item) {
                echo "<li><a href='consulterListe.php?id_liste=" . htmlspecialchars($item['id_liste']) . "'>" . htmlspecialchars($item['item']) . "</a> - " . htmlspecialchars($item['echeance']) . " - #" . htmlspecialchars($item['hexadecimale']) . "</li>";
            }
            ?>
        </ul>

        <!-- test -->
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

        <h2 class="main__subtitle listes__title">Toutes vos listes</h2>

        <a class="main__button" href="ajouterListe.php">Ajouter une liste</a>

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

                echo "<a class='listes__action' href='modifierListe.php?id_liste=" . htmlspecialchars($liste['id_liste']) . "'>Modifier</a>";

                echo "<button type='button' class='listes__action btn-ouvrir-modale' data-id-liste='" . htmlspecialchars($liste['id_liste']) . "' data-nom-liste='" . htmlspecialchars($liste['nom_liste']) . "'>Supprimer</button>";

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


    <?php
    $strRequete = "SELECT id_item, item FROM t_item ORDER BY item";
    $pdosResultat = $pdoConnexion->query($strRequete);
    $arrItems = $pdosResultat->fetchAll();
    $pdosResultat->closeCursor();


    echo $arrItems[0]["item"];
    ?>


</body>

</html>