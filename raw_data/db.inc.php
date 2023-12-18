<?php
function connectToDB()
{
    try {
        $db = new PDO('mysql:host=' . DB_HOST . '; port=' . DB_PORT . '; dbname=' . DB_DB, DB_USER, DB_PASSWORD);
    } catch (PDOException $e) {
        echo "Error!: " . $e->getMessage() . "<br/>";
        die();
    }
    $db->setAttribute(PDO::ATTR_EMULATE_PREPARES, FALSE);

    return $db;
}
function insertDriver($tokens): void
{
    $sql = "INSERT INTO drivers (first_name,last_name, abbr, image, nationality, country, birthdate, birthplace, number, grands_prix_entered, world_championships, podiums, career_points) 
    VALUES (:firstname, :lastname, :abbr, :image, :nationality, :country, :birthdate, :birthplace, :number, :grands_prix_entered, :world_championships, :podiums, :career_points)";
    $stmt = connectToDB()->prepare($sql);
    $stmt->execute($tokens);
}

function insertTeam($tokens): void
{
    $sql = "INSERT INTO teams (name, logo, base, first_team_entry, world_championships,pole_positions,fastest_laps, president, director, technical_manager, chassis, engine, tyres) 
    VALUES (:name, :logo,:base, :first_team_entry, :world_championships,:pole_positions,:fastest_laps, :president, :director, :technical_manager, :chassis, :engine, :tyres) ";
    $stmt = connectToDB()->prepare($sql);
    $stmt->execute($tokens);
}

function getDriverID($name): int
{
    $sql = "SELECT id FROM drivers WHERE first_name = :firstname AND last_name = :lastname";
    $stmt = connectToDB()->prepare($sql);
    $stmt->execute(
        ["firstname" => explode(" ", $name)[0],
            "lastname" => explode(" ", $name)[1]]);

    return $stmt->fetch(PDO::FETCH_COLUMN);
}
function getTeamID($name): int
{
    $sql = "SELECT id FROM teams WHERE name = :name";
    $stmt = connectToDB()->prepare($sql);
    $stmt->execute(
        ["name" => $name]);

    return $stmt->fetch(PDO::FETCH_COLUMN);
}

function insertSeason($tokens): void
{
    $sql = "INSERT INTO seasons (year, driver_id, team_id) 
    VALUES (:season, :driverID, :teamID) ";
    $stmt = connectToDB()->prepare($sql);
    $stmt->execute($tokens);
}
function insertRanking($tokens): void
{
    $sql = "INSERT INTO rankings (position, points, wins, behind, season, driver_id, team_id) 
    VALUES (:position, :points, :wins, :behind, :season, :driver_id, :team_id)";
    $stmt = connectToDB()->prepare($sql);
    $stmt->execute($tokens);
}