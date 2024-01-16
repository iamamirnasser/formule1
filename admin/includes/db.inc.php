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

function getDriverById(int $id): array|bool
{
  $sql = "SELECT drivers.id, biography,first_name,last_name, abbr, number, nationality, country, birthdate, birthplace, grands_prix_entered, drivers.world_championships, podiums, career_points,
  teams.short_name AS team, rankings.season as year, rankings.position, rankings.points, rankings.wins, rankings.id as rankingId
      FROM drivers
      INNER JOIN rankings on drivers.id = rankings.driver_id
      INNER JOIN teams on teams.id = rankings.team_id
      WHERE status = 1  AND drivers.id=$id
      ";

  $stmt = connectToDB()->prepare($sql);
  $stmt->execute([]);

  $driver = $stmt->fetchall(PDO::FETCH_OBJ);
  return $driver;
}
function getTeams(): array
{
  $sql = "SELECT id, short_name as name
      FROM teams
      ";

  $stmt = connectToDB()->prepare($sql);
  $stmt->execute([]);

  return $stmt->fetchall(PDO::FETCH_OBJ);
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
  career_points = :career_points,
  biography = :biography
  WHERE id = :id";

  $stmt = connectToDB()->prepare($sql);
  $stmt->execute($tokens);
}

function deleteById($id): void
{
  $sql = "UPDATE drivers
  SET status = 0
    WHERE id = :id;";

  $stmt = connectToDB()->prepare($sql);
  $stmt->execute(["id" => $id]);
}

function updateRankingById(array $tokens): void
{
  $sql = "UPDATE rankings
  SET 
  position = :position,
  points = :seasonPoints,
  wins = :wins,
  team_id = :team
  WHERE rankings.id = :rankingId";

  $stmt = connectToDB()->prepare($sql);
  $stmt->execute($tokens);

}
function updateSeason(array $tokens): void
{
  $sql = "UPDATE seasons
  SET 
  team_id = :team
  WHERE year = :year AND driver_id = :id";

  $stmt = connectToDB()->prepare($sql);
  $stmt->execute($tokens);
}