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

function isValidLogin(string $user, string $pass): bool|object
{
  $sql = "SELECT id, username, created_at
      FROM users 
      WHERE username=:username 
      AND password=MD5(:password)
      AND status=1";

  $stmt = connectToDB()->prepare($sql);
  $stmt->execute([
    "username" => $user,
    "password" => $pass
  ]);

  $user = $stmt->fetch(PDO::FETCH_OBJ);

  if (!$user)
    return false;

  return $user;
}

function getDrivers(): array
{
  $sql = "SELECT id, CONCAT(first_name,' ',last_name) as name, abbr, number, nationality, country, birthdate, birthplace, grands_prix_entered, world_championships, podiums, career_points
      FROM drivers
      where status = 1";

  $stmt = connectToDB()->prepare($sql);
  $stmt->execute([]);

  $drivers = $stmt->fetchAll(PDO::FETCH_OBJ);
  return $drivers;
}

function getDriverById(int $id): object|bool
{
  $sql = "SELECT id,first_name,last_name, abbr, number, nationality, country, birthdate, birthplace, grands_prix_entered, world_championships, podiums, career_points
      FROM drivers
      where status = 1  AND id=$id"
  ;

  $stmt = connectToDB()->prepare($sql);
  $stmt->execute([]);

  $driver = $stmt->fetch(PDO::FETCH_OBJ);
  return $driver;
}

function updateDriverById(array $tokens): void
{
  $sql = "UPDATE drivers
  SET first_name = :first_name,
  last_name = :last_name,
  abbr = :abbr,
  number = :number,
  country = :country,
  birthdate = :birthdate,
  birthplace = :birthplace,
  grands_prix_entered = :grands_prix_entered,
  world_championships = :world_championships,
  podiums = :podiums,
  career_points = :career_points
  WHERE id = :id";

  $stmt = connectToDB()->prepare($sql);
  $stmt->execute($tokens);
}

function deleteById($id): void
{
  $sql = "DELETE FROM drivers WHERE id = :id;";

  $stmt = connectToDB()->prepare($sql);
  $stmt->execute(["id" => $id]);
}