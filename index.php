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
            <!-- test -->
            <h2 class="main__subtitle listes__title">Toutes vos listes</h2>
            <button class="main__button">Ajouter une liste</button>
    </main>

    <?php
    $strRequete = "SELECT id_item, item FROM t_item ORDER BY item";
    $pdosResultat = $pdoConnexion->query($strRequete);
    $arrItems = $pdosResultat->fetchAll();
    $pdosResultat->closeCursor();


    echo $arrItems[0]["item"];
    ?>


</body>

</html>