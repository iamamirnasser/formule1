<?php
session_start();

if (!isset($_SESSION['uid'])) {
    header("Location: login.php");
    exit;
}

require('ENV.php');
require('includes/db.inc.php');

$drivers = getDrivers();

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
    <meta http-equiv="Content-type" content="text/html; charset=utf-8" />
    <title>private admin webpage</title>
    <?php include("includes/cs.inc.php"); ?>
</head>

<body style="padding-inline: 80px">
    <p><a href="logout.php">Log out</a></p>
    <p>Welcome,
        <?= $_SESSION['username']; ?>
    </p>


    <h1>Formule 1</h1>

    <table class="table table-striped">
        <thead>
            <tr>
                <th scope="col">id</th>
                <th scope="col">FirstName</th>
                <th scope="col">LastName</th>
                <th scope="col">abbr</th>
                <th scope="col">number</th>
                <th scope="col">nationality</th>
                <th scope="col">country</th>
                <th scope="col">birthdate</th>
                <th scope="col">birthplace</th>
                <th scope="col">grands prix entered</th>
                <th scope="col">world championships</th>
                <th scope="col">podiums</th>
                <th scope="col">career points</th>
                <th scope="col"></th>
                <th scope="col"></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($drivers as $driver): ?>
                <tr>
                    <th scope="row">
                        <?= $driver->id ?>
                    </th>

                    <td>
                        <?= $driver->first_name ?>
                    </td>
                    <td>
                        <?= $driver->last_name ?>
                    </td>
                    <td>
                        <?= $driver->abbr ?>
                    </td>
                    <td>
                        <?= $driver->number ?>
                    </td>
                    <td>
                        <?= $driver->nationality ?>
                    </td>
                    <td>
                        <?= $driver->country ?>
                    </td>
                    <td>
                        <?= $driver->birthdate ?>
                    </td>
                    <td>
                        <?= $driver->birthplace ?>
                    </td>
                    <td>
                        <?= $driver->grands_prix_entered ?>
                    </td>
                    <td>
                        <?= $driver->world_championships ?>
                    </td>
                    <td>
                        <?= $driver->podiums ?>
                    </td>
                    <td>
                        <?= $driver->career_points ?>
                    </td>
                    <td>
                        <a href="#">Edit</a>
                    </td>
                    <td>
                        <a href="#">Delete</a>
                    </td>

                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>


</body>

</html>