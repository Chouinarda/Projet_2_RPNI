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
<link rel="stylesheet" href="<?php echo $niveau; ?>assets/css/style.css">    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil</title>
</head>

<body class="body">
    <header class="header">
        <figure class="contenant__logo" >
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