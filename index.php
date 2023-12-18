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
    <title>public webpage</title>
    <link rel="icon" type="image/x-icon" href="favicon.ico">
    <?php include("includes/cs.inc.php"); ?>
</head>

<body>
    <header>
        <h1>formule 1</h1>
        <button class="btn login">Login</button>
        <button class="btn register">Register</button>
    </header>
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
</body>

</html>