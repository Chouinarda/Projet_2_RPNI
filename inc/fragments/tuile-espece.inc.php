<article class="bloc-especes__espece espece">
    <div class="espece__conteneur">
        <?php
        $strRequeteImageEspece = "SELECT nom_image, `bas-de-vignette` FROM images WHERE espece_id = {$arrEspeces[$compteur]['id']}";
        $pdosResultatImageEspece = $pdoConnexion->query($strRequeteImageEspece);
        $arrInfosImage = $pdosResultatImageEspece->fetch();
        $pdosResultatImageEspece->closeCursor();
        ?>
        <img src="<?= $niveau ?>assets/images/<?= $arrInfosImage['nom_image'] ?>" alt="" class="espece__img">
        <div class="espece__infos">
            <div class="espece__conteneur-pastilles">
                <p class='contenu-groupe qc-lozenge qc-complementary'><?= $arrEspeces[$compteur]['nom_groupe'] ?></p>

                <?php
                if ($arrEspeces[$compteur]['statut_LEMV'] === 'Vulnérable') {

                    $strClasseStatut = 'qc-warning';
                } else {

                    $strClasseStatut = 'qc-error';
                } ?>

                <p class='contenu-paragraphe qc-lozenge <?= $strClasseStatut ?>'><?= $arrEspeces[$compteur]['statut_LEMV'] ?></p>
            </div>

            <h3 class="espece__nom"><?= $arrEspeces[$compteur]['nom_francais'] ?></h3>
            <p class="espece__nom-scientifique"><?= $arrEspeces[$compteur]['nom_francais'] ?></p>
            <a href="<?= $niveau ?>especes/fiche/index.php?id_especes=<?= $arrEspeces[$compteur]['id'] ?>" class="especes__voir-fiche">Voir la fiche de l'espèce<qc-icon icon="arrow_upward" size="md" rotate="90"></qc-icon></a>
        </div>
    </div>

</article>