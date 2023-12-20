<?php
function connectToDB()
{
  try {
    $db = new PDO('mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_DB . ';charset=utf8', DB_USER, DB_PASSWORD);
  } catch (PDOException $e) {
    echo "Error!: " . $e->getMessage() . "<br/>";
    die();
  }
  $db->setAttribute(PDO::ATTR_EMULATE_PREPARES, FALSE);

  return $db;
}

function getdrivers(): array
{
  $sql = "SELECT first_name as firstName, last_name as lastName, number, image, teams.name as team
  FROM drivers
  INNER JOIN seasons ON seasons.driver_id = drivers.id
  INNER JOIN teams ON seasons.team_id = teams.id
  INNER JOIN rankings ON rankings.driver_id = drivers.id
  WHERE seasons.year = 2023 AND rankings.season = 2023
  ORDER BY position";


  $stmt = connectToDB()->prepare($sql);
  $stmt->execute();

  $driver = $stmt->fetchall(PDO::FETCH_OBJ);

  return $driver;
}