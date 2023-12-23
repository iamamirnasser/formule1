<?php
require('ENV.php');
require('includes/db.inc.php');

$drivers = getdrivers();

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
    <title>Formule 1 Drivers</title>
    <link rel="icon" type="image/x-icon" href="favicon.ico">
    <?php include("includes/cs.inc.php"); ?>
</head>

<body>
    <header>
        <h1>formule 1</h1>
        <a href="admin/login.php" class="btn login">Login</a>
        <a href="admin/register.php" class="btn register">Register</a>
    </header>
    <div class="navbar">

        <div>Season: All
            <ul>
                <li>All</li>
                <li>2023</li>
                <li>2022</li>
                <li>2020</li>
                <li>2019</li>
            </ul>
        </div>

        <div>Sort by: Career points
            <ul>
                <li>Name</li>
                <li>Career points</li>
                <li>podiums</li>
                <li>Championships</li>
                <li>GP entered</li>
            </ul>
        </div>

    </div>
    <main>
        <?php foreach ($drivers as $driver): ?>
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
                    <p class="number">
                        <?= $driver->number ?>
                    </p>
                    <img src="<?= $driver->image ?>" alt="picture of <?= $driver->firstName . " " . $driver->lastName ?>" />
                </div>
            </div>
        <?php endforeach; ?>
    </main>
    <footer>

        <img src="/images/f1-logos_black.png" alt="f1 logo">
        <p>©
            <?= date('Y') ?> Formula One World Championship Limited
        </p>

    </footer>
</body>

</html>