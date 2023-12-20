<?php
session_start();

$drivers = getdrivers();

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
    <title>private admin webpage</title>
    <?php include("includes/cs.inc.php"); ?>
</head>

<body>
    <p><a href="logout.php">Log out</a></p>
    <p>Welcome,
        <?= $_SESSION['username']; ?>
    </p>


    <h1>Formule 1</h1>

    <table class="table">
        <thead>
            <tr>
                <th scope="col">id</th>
                <th scope="col">First Name</th>
                <th scope="col">Last Name</th>
                <th scope="col">abbr</th>
                <th scope="col">number</th>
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

                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>


</body>

</html>