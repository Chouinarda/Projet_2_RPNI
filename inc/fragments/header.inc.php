<?php
//header du site

//requete utilisateur
$strRequeteIdentifiant = "SELECT prenom, nom FROM t_utilisateur WHERE id_utilisateur = :id_utilisateur";
$pdosResultatIdentifiant = $pdoConnexion->prepare($strRequeteIdentifiant);
$pdosResultatIdentifiant->bindValue(':id_utilisateur', $strIdutilisateur, PDO::PARAM_INT);
$pdosResultatIdentifiant->execute();

$arrIdentifiant = array();
while ($ligne = $pdosResultatIdentifiant->fetch(PDO::FETCH_ASSOC)) {
    $arrIdentifiant[] = $ligne;
}
$pdosResultatIdentifiant->closeCursor();
?>
<header class="header">
    <?php
    echo "<a class='header__contenant-logo' href='" . $niveau . "index.php'>";
    echo "<span class='header__logo'>Todooo</span>";
    echo "</a>";

    echo "<p class='header__utilisateur'>";
    if (count($arrIdentifiant) > 0) {
        echo $arrIdentifiant[0]["prenom"] . " " . $arrIdentifiant[0]["nom"];
    }
    echo "</p>";
    ?>

    <!-- avatar -->
    <svg class="header__avatar" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none">
        <circle cx="12" cy="12" r="11" fill="#fbe5e3" stroke="#2b1a1a" stroke-width="1.2" />
        <circle cx="12" cy="9" r="3.2" fill="#2b1a1a" />
        <path d="M5.5 19.5c.6-3.2 3-4.8 6.5-4.8s5.9 1.6 6.5 4.8" fill="#2b1a1a" />
    </svg>

    <?php
    echo "<a class='header__bouton-deconnexion' href='" . $niveau . "deconnexion.php'>Déconnexion</a>";

    //recherche
    echo "<form class='header__recherche recherche' action='" . $niveau . "recherche.php' method='get'>";
    ?>
        <div class="recherche__champ">
            <svg class="recherche__icone" viewBox="0 0 24 24" fill="currentColor">
                <path d="M15.5 14h-.79l-.28-.27A6.47 6.47 0 0 0 16 9.5 6.5 6.5 0 1 0 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z" />
            </svg>
            <input class="recherche__input" type="search" name="q" placeholder="Rechercher..." aria-label="Rechercher">
        </div>
        <button class="recherche__bouton" type="submit">Rechercher</button>
    </form>

    <!-- navigation -->
    <nav class="header__nav">
        <ul class="header__nav__list">
            <li class="header__nav__item">
                <?php
                $strClasseContact = "header__nav__lien";
                if ($strNavActif == 'Contact') {
                    $strClasseContact = "header__nav__lien header__nav__lien--actif";
                }
                echo "<a href='#' class='" . $strClasseContact . "'>Contact</a>";
                ?>
            </li>
            <li class="header__nav__item">
                <?php
                $strClasseAccueil = "header__nav__lien";
                if ($strNavActif == 'Accueil') {
                    $strClasseAccueil = "header__nav__lien header__nav__lien--actif";
                }
                echo "<a href='" . $niveau . "index.php' class='" . $strClasseAccueil . "'>Accueil</a>";
                ?>
            </li>
            <li class="header__nav__item">
                <?php
                $strClasseAPropos = "header__nav__lien";
                if ($strNavActif == 'À propos') {
                    $strClasseAPropos = "header__nav__lien header__nav__lien--actif";
                }
                echo "<a href='#' class='" . $strClasseAPropos . "'>À propos</a>";
                ?>
            </li>
        </ul>
    </nav>
</header>