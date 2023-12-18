<?php
session_start();

if (!isset($_SESSION['uid'])) {
    header("Location: login.php");
    exit;
}

require('ENV.php');
require('includes/db.inc.php');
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

    <h1>private admin webpage</h1>

</body>

</html>