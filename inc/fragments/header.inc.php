<header class="header">
    <qc-piv-header title-text="Objectif Biodiversité Québec" title-url alt-logo="Accédez à Québec.ca"
        enable-search="true" show-search="true" alt-language-text="English" alt-language-url="?lang=en" join-us-text="Nous joindre" join-us-url="<?php echo $niveau ?>nous-contacter/" go-to-content-anchor="#contenu">
        <form slot="search-zone" method="get" action="https://www.google.ca/search">
            <qc-search-bar name="q" piv-background></qc-search-bar>
        </form>
    </qc-piv-header>
    <nav class="header__nav nav">
        <ul class="nav__liste-liens qc-container">
            <li class="nav__liste-item">
                <a href="<?= $niveau ?>index.php" class="nav__lien <?php if ($strNavActif === "Accueil") echo "nav__lien--actif" ?>">Accueil</a>
            </li>
            <li class="nav__liste-item">
                <a href="<?= $niveau ?>especes/index.php" class="nav__lien <?php if ($strNavActif === "Espèces") echo "nav__lien--actif" ?>">Espèces</a>
            </li>
            <li class="nav__liste-item">
                <a href="#" class="nav__lien <?php if ($strNavActif === "À propos") echo "nav__lien--actif" ?>">À propos</a>
            </li>
            <li class="nav__liste-item">
                <a href="#" class="nav__lien <?php if ($strNavActif === "Nous contacter") echo "nav__lien--actif" ?>">Nous contacter</a>
            </li>
        </ul>
    </nav>
</header>