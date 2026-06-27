<?php

$classementFilmAnnee = [
    "1990" => [
        ["titre" => "Les Affranchis", "description" => "Le chef-d'œuvre de Martin Scorsese qui suit la vie d'Henry Hill et son ascension au sein de la mafia new-yorkaise."]
    ],
    "1991" => [],
    "1992" => [
        ["titre" => "Reservoir Dogs", "description" => "Le premier film coup de poing de Quentin Tarantino. Un braquage de diamants tourne mal et la paranoïa s'installe."]
    ],
    "1993" => [
        ["titre" => "Il était une fois le Bronx", "description" => "Réalisé par Robert De Niro, l'histoire d'un jeune garçon tiraillé entre son père honnête et un boss de la mafia locale."],
        ["titre" => "L'Impasse", "description" => "Brian De Palma retrouve Al Pacino dans le rôle de Carlito Brigante, un ancien truand qui tente désespérément de se ranger."]
    ],
    "1994" => [
        ["titre" => "Pulp Fiction", "description" => "L'odyssée sanglante et ironique de tueurs à gages, d'un boxeur et de gangsters interconnectés dans les rues de L.A."],
        ["titre" => "Little Odessa", "description" => "Un tueur à gages de la mafia russo-américaine retourne dans son quartier d'origine à Brooklyn et retrouve sa famille."]
    ],
    "1995" => [
        ["titre" => "Heat", "description" => "Le face-à-face légendaire au sommet entre un braqueur d'élite (Robert De Niro) et un flic obsessionnel (Al Pacino)."],
        ["titre" => "Usual Suspects", "description" => "Cinq criminels se rencontrent lors d'une garde à vue. Derrière ce coup se cache le mythique et insaisissable Keyser Söze."]
    ],
];
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Évaluation PHP 2 - Films</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <header>
        <h1>CinéGangster</h1>
    </header>

    <nav>
        <?php foreach ($classementFilmAnnee as $year => $films): ?>
            <a href="?annee=<?= $year ?>"><?= $year ?></a><br>
        <?php endforeach; ?>
    </nav>



    <main>
        <?php if (isset($_GET["annee"])): ?>

            <?php
            $anneeSelectionnee = $_GET["annee"];
            ?>

            <?php if (isset($classementFilmAnnee[$anneeSelectionnee]) && count($classementFilmAnnee[$anneeSelectionnee]) > 0): ?>

                <h2>Films sortis en <?= $anneeSelectionnee ?> :</h2>

                <?php foreach ($classementFilmAnnee[$anneeSelectionnee] as $film): ?>
                    <h3><?= $film["titre"] ?></h3>
                    <p><?= $film["description"] ?></p>
                <?php endforeach; ?>

            <?php else: ?>
                <p>Aucun résultat pour cette année.</p>
            <?php endif; ?>

        <?php else: ?>
            <p>Veuillez choisir une année ci-dessus pour afficher les films.</p>
        <?php endif; ?>
    </main>

</body>

</html>