<?php
$strRequeteActualites = "SELECT id, date, DATE_FORMAT(date, '%d %M %Y') as date_formatee, titre, texte
                         FROM actualites
                         ORDER BY rand()
                         LIMIT 3";
$pdosResultatActualites = $pdoConnexion->query($strRequeteActualites);
$arrActualites = $pdosResultatActualites->fetchAll();
?>
<div class="actualites">
    <div class="actualites__conteneur qc-row">
        <?php foreach ($arrActualites as $arrDetailsActualite) {

            switch ($arrDetailsActualite['id']) {
                case 2:
                    $strCheminImage = "{$niveau}assets/images/IMG_CS-nordique_JordiSegers.jpg";
                    break;

                case 3:
                    $strCheminImage = "{$niveau}assets/images/IMG_Beluga_GREMM.jpg";
                    break;

                case 4:
                    $strCheminImage = "{$niveau}assets/images/IMG_Tortue-bois_FrederickLelievre.jpg";
                    break;

                case 5:
                    $strCheminImage = "{$niveau}assets/images/IMG_Pygargue-tete-blanche_FrederickLelievre.jpg";
                    break;

                default:
                    $strCheminImage = "{$niveau}assets/images/IMG_Caribou-forestier_JoelleTaillon.jpg";
                    break;
            }

        ?>
            <article class="actualites__article article qc-col-md-4">
                <header class="article__header">
                    <img src="<?= $strCheminImage ?>" alt="" class="article__img">
                    <p class="article__date"><time datetime="<?= $arrDetailsActualite['date'] ?>"><?= $arrDetailsActualite['date_formatee'] ?></time></p>
                    <h3 class="article__titre"><a href="#"><?= $arrDetailsActualite['titre'] ?></a></h3>
                </header>
                <?php
                $intPosFermetureBalise = strpos($arrDetailsActualite['texte'], '</p>');
                $strParagraphe = substr($arrDetailsActualite['texte'], 0, $intPosFermetureBalise + 4);

                echo $strParagraphe;
                ?>
            </article>
        <?php } ?>
    </div>
    <hr>
    <a href="#" class="actualites__voir-tout">Voir toutes les nouvelles <qc-icon icon="arrow_upward" size="md" rotate="90"></qc-icon></a>
</div>