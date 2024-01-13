<?php
require('ENV.php');
require('includes/db.inc.php');

$driver = NULL;
$driverId = NULL;
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $driverId = (int) $_GET['id'];
    $driver = getDriver($driverId);
    $teamLong = explode(",", $driver->teamLong);
    $driver->team = $teamLong[count($teamLong) - 1];

    if (!$driver) {
        header("Location: index.php");
        exit;
    }

}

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
        <a class="logo" href="index.php">formule 1</a>
        <a href="admin/login.php" class="btn login">Login</a>
        <!-- <a href="admin/register.php" class="btn register">Register</a> -->
    </header>
    <main class="detail__container">
        <div class="detail__container--image">
            <div class="image__container">
                <img class="detail__container--image"
                    src="/images/drivers/<?= $driver->image_1 != NULL ? $driver->last_name : "no-image" ?>.jpg" />
            </div>
            <div class="driver_number">
                <span>
                    <?= $driver->number ?>
                </span>
                <img src="https://media.formula1.com/content/dam/fom-website/flags/<?= $driver->country ?>.gif"
                    class="country_flag">
                <h1>
                    <?= $driver->fullName ?>
                </h1>
            </div>
        </div>
        <div class="detail__container--info">
            <table>
                <tr>
                    <th><span>Team</span></th>
                    <td>
                        <?= $driver->team ?>
                    </td>
                </tr>
                <tr>
                    <th><span>Country</span></th>
                    <td>
                        <?= $driver->country ?>
                    </td>
                </tr>
                <tr>
                    <th><span>Podiums</span></th>
                    <td>
                        <?= $driver->podiums ?>
                    </td>
                </tr>
                <tr>
                    <th><span>Points</span></th>
                    <td>
                        <?= $driver->career_points ?>
                    </td>
                </tr>
                <tr>
                    <th><span>Grands Prix entered</span></th>
                    <td>
                        <?= $driver->grands_prix_entered ?>
                    </td>
                </tr>
                <tr>
                    <th><span>World Championship</span></th>
                    <td>
                        <?= $driver->world_championships ?>
                    </td>
                </tr>
                <tr>
                    <th><span>Date of birth</span></th>
                    <td>
                        <?= $driver->birthdate ?>
                    </td>
                </tr>
                <tr>
                    <th><span>Place of birth</span></th>
                    <td>
                        <?= $driver->birthplace ?>
                    </td>
                </tr>
            </table>
        </div>
        <div class="detail__container--biography">
            <h1>Biography</h1>
            <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Dolorum vero et esse itaque temporibus facere
                harum, nam laudantium ullam consequatur adipisci animi ea impedit excepturi inventore, veritatis sit
                magni reprehenderit. Lorem ipsum dolor sit amet consectetur adipisicing elit. Amet repellendus suscipit
                quasi ipsum in exercitationem qui quas dolor sint eos repellat autem enim, doloremque quia odit tempore
                architecto illum quaerat.</p>
        </div>
        <div class="seasons">
            <table>
                <tr>
                    <th>Year</th>
                    <th>Team</th>
                    <th>Position</th>
                    <th>Points</th>
                    <th>Podiums</th>
                </tr>
                <?php
                $seasons = explode(",", $driver->seasons);
                $teamShort = explode(",", $driver->teamShort);
                $position = explode(",", $driver->position);
                $points = explode(",", $driver->points);
                $wins = explode(",", $driver->wins);

                for ($i = 0; $i < count($seasons); $i++): ?>
                    <tr>
                        <td>
                            <?= $seasons[$i] ?>
                        </td>
                        <td>
                            <?= $teamShort[$i] ?>
                        </td>
                        <td>
                            <?= $position[$i] ?>
                        </td>
                        <td>
                            <?= $points[$i] ?>
                        </td>
                        <td>
                            <?= $wins[$i] ?>
                        </td>
                    </tr>
                <?php endfor ?>
            </table>
        </div>
    </main>
    <footer>
        <a href="index.php">
            <img src="/images/f1-logos_black.png" alt="f1 logo">
        </a>
        <p>©
            <?= date('Y') ?> Formula One World Championship Limited
        </p>

    </footer>
</body>

</html>