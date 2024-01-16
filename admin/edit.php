<?php
session_start();

if (!isset($_SESSION['uid'])) {
    header("Location: login.php");
    exit;
}

require('ENV.php');
require('includes/db.inc.php');

// check if id is set else redirect to home page
if (isset($_GET["id"])) {
    $id = $_GET["id"];
} else {
    header("Location: index.php");
    exit;
}


$driver = getDriverById($id);
// if the databse returns false because the id doesn't exit, return to home page
if (!$driver) {
    header("Location: index.php");
    exit;
}
$teams = getTeams();
$errors = [];

// validation
if (count($_POST) > 0) {
    if (!isset($_POST["firstname"]) || strlen(trim($_POST["firstname"])) == 0) {
        $errors["firstname"] = true;
    }
    if (!isset($_POST["lastname"]) || strlen(trim($_POST["lastname"])) == 0) {
        $errors["lastname"] = true;
    }
    if (!isset($_POST["abbr"]) || strlen(trim($_POST["abbr"])) != 3) {
        $errors["abbr"] = true;
    }
    if (!isset($_POST["number"]) || ($_POST["number"] <= 0 || $_POST["number"] >= 100)) {
        $errors["number"] = true;
    }
    if (!isset($_POST["country"]) || strlen(trim($_POST["country"])) == 0) {
        $errors["country"] = true;
    }
    if (!isset($_POST["birthdate"])) {
        $errors["birthdate"] = true;
    } else {
        $dateToCheck = explode("-", $_POST["birthdate"]);
        if (count($dateToCheck) != 3 || !checkdate((int) $dateToCheck[1], (int) $dateToCheck[2], (int) $dateToCheck[0])) {

            $errors["birthdate"] = true;
        }
    }
    if (!isset($_POST["birthplace"]) || strlen(trim($_POST["birthplace"])) == 0) {
        $errors["birthplace"] = true;
    }
    if (!isset($_POST["gp"]) || (int) $_POST["gp"] < 0) {
        $errors["gp"] = true;
    }
    if (!isset($_POST["titles"]) || (int) $_POST["titles"] < 0) {
        $errors["titles"] = true;
    }
    if (!isset($_POST["podiums"]) || (int) $_POST["podiums"] < 0) {
        $errors["podiums"] = true;
    }
    if (!isset($_POST["points"]) || (int) $_POST["points"] < 0) {
        $errors["points"] = true;
    }

    // text area
    if (!isset($_POST["biography"]) ||  strlen(trim($_POST["biography"])) > 1500 || strlen(trim($_POST["biography"])) < 10) {
        $errors["biography"] = true;
    }

    if (count($errors) == 0) {
        $tokens = [
            "id" => $driver[0]->id,
            "first_name" => trim($_POST["firstname"]),
            "last_name" => trim($_POST["lastname"]),
            "abbr" => trim($_POST["abbr"]),
            "number" => $_POST["number"],
            "country" => trim($_POST["country"]),
            "birthdate" => $_POST["birthdate"],
            "birthplace" => trim($_POST["birthplace"]),
            "grands_prix_entered" => $_POST["gp"],
            "world_championships" => $_POST["titles"],
            "podiums" => $_POST["podiums"],
            "career_points" => $_POST["points"],
            "biography" => $_POST["biography"]
        ];
        for ($i = 0; $i < count($_POST["rankingId"]); $i++) {
            $tokens2 = [
                "rankingId" => $_POST["rankingId"][$i],
                "seasonPoints" => $_POST["seasonPoints"][$i],
                "team" => $_POST["team"][$i],
                "position" => $_POST["position"][$i],
                "wins" => $_POST["wins"][$i],
            ];
            $tokens3 = [
                "id" => $driver[0]->id,
                "team" => $_POST["team"][$i],
                "year" => $_POST["year"][$i]

            ];
            updateRankingById($tokens2);
            updateSeason($tokens3);
        }

        updateDriverById($tokens);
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
        <?php if ($errors): ?>
            <div class="alert">
                The inputs highlighted in red are invalid
            </div>
        <?php endif; ?>
        <form action="edit.php?id=<?= $driver[0]->id ?>" method="POST">
            <div <?= isset($errors["firstname"]) ? "class='invalid'" : "" ?>>
                <label for="firstname">First name</label>
                <input type="text" id="firstname" name="firstname"
                    value="<?= isset($_POST["firstname"]) ? $_POST["firstname"] : $driver[0]->first_name ?>" required>
            </div>
            <div <?= isset($errors["lastname"]) ? "class='invalid'" : "" ?>>
                <label for="lastname">Last name</label>
                <input type="text" id="lastname" name="lastname"
                    value="<?= isset($_POST["lastname"]) ? $_POST["lastname"] : $driver[0]->last_name ?>" required>
            </div>
            <div <?= isset($errors["abbr"]) ? "class='invalid'" : "" ?>>
                <label for="abbr">Abbreviation</label>
                <input type="text" id="abbr" name="abbr"
                    value="<?= isset($_POST["abbr"]) ? $_POST["abbr"] : $driver[0]->abbr ?>" required>
            </div>
            <div <?= isset($errors["number"]) ? "class='invalid'" : "" ?>>
                <label for="number">Number</label>
                <input type="number" id="number" name="number"
                    value="<?= isset($_POST["number"]) ? $_POST["number"] : $driver[0]->number ?>" required min="1"
                    max="100">
            </div>
            <div <?= isset($errors["country"]) ? "class='invalid'" : "" ?>>
                <label for="country">Country</label>
                <input type="text" id="country" name="country"
                    value="<?= isset($_POST["country"]) ? $_POST["country"] : $driver[0]->country ?>" required>
            </div>
            <div <?= isset($errors["birthdate"]) ? "class='invalid'" : "" ?>>
                <label for="birthdate">Birthdate</label>
                <input type="date" id="birthdate" name="birthdate"
                    value="<?= isset($_POST["birthdate"]) ? $_POST["birthdate"] : $driver[0]->birthdate ?>" required>
            </div>
            <div <?= isset($errors["birthplace"]) ? "class='invalid'" : "" ?>>
                <label for="birthplace">Birthplace</label>
                <input type="text" id="birthplace" name="birthplace"
                    value="<?= isset($_POST["birthplace"]) ? $_POST["birthplace"] : $driver[0]->birthplace ?>" required>
            </div>
            <div <?= isset($errors["gp"]) ? "class='invalid'" : "" ?>>
                <label for="gp">GP entered </label>
                <input type="number" id="gp" name="gp"
                    value="<?= isset($_POST["gp"]) ? $_POST["gp"] : $driver[0]->grands_prix_entered ?>" required
                    min="0">
            </div>
            <div <?= isset($errors["titles"]) ? "class='invalid'" : "" ?>>
                <label for="titles">Titles</label>
                <input type="number" id="titles" name="titles"
                    value="<?= isset($_POST["titles"]) ? $_POST["titles"] : $driver[0]->world_championships ?>" required
                    min="0">
            </div>
            <div <?= isset($errors["podiums"]) ? "class='invalid'" : "" ?>>
                <label for="podiums">Podiums</label>
                <input type="number" id="podiums" name="podiums"
                    value="<?= isset($_POST["podiums"]) ? $_POST["podiums"] : $driver[0]->podiums ?>" required min="0">
            </div>
            <div <?= isset($errors["points"]) ? "class='invalid'" : "" ?>>
                <label for="points">Points</label>
                <input type="number" id="points" name="points"
                    value="<?= isset($_POST["points"]) ? $_POST["points"] : $driver[0]->career_points ?>" required
                    min="0" placeholder="0">
            </div>

            <div id="textarea" <?= isset($errors["biography"]) ? "class='invalid'" : "" ?>>
                <label for="biography">Biography</label>
                <textarea id="biography" name="biography" rows="10"
                    value="<?= isset($_POST["biography"]) ? $_POST["biography"] : $driver[0]->biography?>" required
                    min="0" placeholder="max 1500 characters"><?= $driver[0]->biography?></textarea>
            </div>

            <?php foreach ($driver as $season): ?>
                <div class="season">
                    <h2>
                        <?= $season->year ?>
                    </h2>
                    <input type="hidden" name="rankingId[]" value="<?= $season->rankingId ?>">
                    <input type="hidden" name="year[]" value="<?= $season->year ?>">
                    <div>
                        <label for="team_<?= $season->rankingId ?>">Team</label>
                        <select id="team_<?= $season->rankingId ?>" name="team[]">
                            <?php foreach ($teams as $team): ?>
                                <option value="<?= $team->id ?>" <?= $team->name == $season->team ? "selected" : "" ?>>
                                    <?= $team->name ?>
                                </option>
                            <?php endforeach ?>
                        </select>
                    </div>
                    <div>
                        <label for="position_<?= $season->rankingId ?>">position</label>
                        <input type="number" id="position_<?= $season->rankingId ?>" name="position[]"
                            value="<?= $season->position ?>" required min="0" placeholder="0">
                    </div>
                    <div>
                        <label for="points_<?= $season->rankingId ?>">Points</label>
                        <input type="number" id="points_<?= $season->rankingId ?>" name="seasonPoints[]"
                            value="<?= $season->points ?>" required min="0" placeholder="0">
                    </div>
                    <div>
                        <label for="wins_<?= $season->rankingId ?>">Wins</label>
                        <input type="number" id="wins_<?= $season->rankingId ?>" name="wins[]" value="<?= $season->wins ?>"
                            required min="0" placeholder="0">
                    </div>

                </div>
            <?php endforeach ?>

      

            <input type="submit" value="Submit">
            <a href="index.php">Back</a>
        </form>
    </main>

</body>

</html>