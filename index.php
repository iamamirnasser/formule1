<?php
require('ENV.php');
require('includes/db.inc.php');

// All the seasons we allow to filter on
$validSeasons = ["All", 2023, 2022, 2021, 2020, 2019];
// default is all seasons
$season = $validSeasons[0];
// if a season is given check if it's in the allowed list and set the season to the selected one
if (isset($_GET["season"]) && in_array($_GET["season"], $validSeasons)) {
    $season = $_GET["season"];
}

// All the order option we allow and their column name in the database
$validSorts = [
    "Points" => "rankings.points",
    "Podiums" => "podiums",
    "Championships" => "drivers.world_championships",
    "GP entered" => "grands_prix_entered",
    "Last Name" => "last_name",
    "First Name" => "first_name"
];
// default is career points or season points
$sort = $validSorts["Points"];
// if a sort option is given check if it's in the allowed list and set sort to the selected one
if (isset($_GET["sort"]) && array_key_exists($_GET["sort"], $validSorts)) {
    $sort = $validSorts[$_GET["sort"]];
}

$sortsAbbr = [
    "Points" => "rankings.points",
    "Podiums" => "podiums",
    "Titles" => "drivers.world_championships",
    "GP" => "grands_prix_entered"
];

// get drivers with selected filter and order from database
$drivers = getdrivers($season, $sort);

// echo "<pre>";
// print_r($drivers);
// echo "</pre>";

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta property="og:title" content="Formule 1" />
    <meta property="og:url" content="https://formule1.s12.syntradeveloper.be/" />
    <meta property="og:image" content="https://formule1.s12.syntradeveloper.be/images/formule1.jpg" />
    <title>Formule 1 Drivers</title>
    <link rel="icon" type="image/x-icon" href="favicon.ico">
    <?php include("includes/cs.inc.php"); ?>
</head>

<body>
    <header>
        <a class="logo" href="index.php">formule 1</a>
        <a href="admin/login.php" class="btn login">Login</a>
        <!-- <a href="admin/register.php" class="btn register">Register</a> -->
    </header>
    <div class="navbar">

        <div class="season">Season:
            <?= $season ?>
            <ul>
                <?php foreach ($validSeasons as $validSeason): ?>
                    <li><a
                            href="index.php?<?= isset($_GET["sort"]) ? 'sort=' . $_GET["sort"] . '&' : '' ?>season=<?= $validSeason ?>">
                            <?= $validSeason ?>
                        </a></li>
                <?php endforeach; ?>
            </ul>
        </div>

        <div class="sort">Sort by:
            <?= array_search($sort, $validSorts) ?>
            <ul>
                <?php foreach ($validSorts as $validSort => $key): ?>
                    <li><a
                            href="index.php?<?= isset($_GET["season"]) ? 'season=' . $_GET["season"] . '&' : '' ?>sort=<?= $validSort ?>">
                            <?= $validSort ?>
                        </a></li>
                <?php endforeach; ?>

            </ul>
        </div>

    </div>
    <main>
        <?php foreach ($drivers as $driver): ?>
            <a href="driverDetail.php?id=<?= $driver->id ?>">
                <div class="driver">
                    <p class="name firstname">
                        <?= $driver->firstName ?>
                    </p>
                    <p class="name lastname">
                        <?= $driver->lastName ?>
                    </p>

                    <p class="team">
                        <?= $driver->team ?>
                    </p>
                    <div>

                        <p class="number" style="color: <?= $driver->teamColor ?>">
                            <?= $driver->number ?>
                        </p>
                        <?php if ($sort != "first_name" && $sort != "last_name"): ?>
                            <div class="points">
                                <p>
                                    <?= array_search($sort, $sortsAbbr) ?>
                                </p>
                                <p>
                                    <?= $driver->filter ?>
                                </p>
                            </div>
                        <?php endif; ?>
                        <img src="<?= $driver->image ?>"
                            alt="picture of <?= $driver->firstName . " " . $driver->lastName ?>" />
                    </div>
                </div>
            </a>
        <?php endforeach; ?>
    </main>
    <footer>
        <a href="index.php">
            <img src="./images/f1-logos_black.png" alt="f1 logo">
        </a>
        <p>©
            <?= date('Y') ?> Formula One World Championship Limited
        </p>

    </footer>
</body>

</html>