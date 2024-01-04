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

<body>

    <header>
        <a class="logo" href="../index.php"> Formule 1 </a>

        <div class="userinfo">
            <p class>Welcome,
                <?= $_SESSION['username']; ?>
            </p>
            <a href="logout.php" class="btn">Logout</a>
        </div>

    </header>


    <main>
        <form action="">
            <div>
                <label for="firstname">First name</label>
                <input type="text" id="firstname" name="firstname">
            </div>
            <div>
                <label for="lastname">Last name</label>
                <input type="text" id="lastname" name="lastname">
            </div>
            <div>
                <label for="abbr">Abbreviation</label>
                <input type="text" id="abbr" name="abbr">
            </div>
            <div>
                <label for="number">Number</label>
                <input type="number" id="number" name="number">
            </div>
            <div>
                <label for="country">Country</label>
                <input type="text" id="country" name="country">
            </div>
            <div>
                <label for="birthday">Birthday</label>
                <input type="date" id="birthday" name="birthday">
            </div>
            <div>
                <label for="birthplace">Birthplace</label>
                <input type="text" id="birthplace" name="birthplace">
            </div>
            <div>
                <label for="gp">GP entered </label>
                <input type="number" id="gp" name="gp">
            </div>
            <div>
                <label for="titles">Titles</label>
                <input type="number" id="titles" name="titles">
            </div>
            <div>
                <label for="podiums">Podiums</label>
                <input type="number" id="podiums" name="podiums">
            </div>
            <div>
                <label for="points">Points</label>
                <input type="number" id="points" name="points">
            </div>
            <div>

                <input type="submit" value="Submit">
                <a href="index.php"> <button> Back</button></a>
            </div>
        </form>
    </main>

</body>

</html>