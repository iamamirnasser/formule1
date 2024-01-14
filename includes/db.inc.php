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

function getdrivers($season, $sort): array
{
  // default order is descending. we want to show the highest number first. when we order by a name we want to sort alphabetically
  $order = "DESC";
  if ($sort == "last_name" || $sort == "first_name") {
    $order = "ASC";
  }
  // if no season is selected we give the total career points. else we show the points of the selected season
  if ($season == "All" && $sort == "rankings.points") {
    $sort = "career_points";
  }
  // if no season is selected we return all drivers with their latest team
  if ($season != "All") {
    $sql = "SELECT drivers.id, first_name as firstName,  last_name as lastName, number, image, teams.short_name as team, teams.color as teamColor, $sort as filter
  FROM drivers
  INNER JOIN seasons ON seasons.driver_id = drivers.id
  INNER JOIN teams ON seasons.team_id = teams.id
  INNER JOIN rankings ON rankings.driver_id = drivers.id
  where status = 1
  AND seasons.year = $season
  AND rankings.season = $season
  GROUP BY drivers.id
  ORDER BY $sort $order, career_points DESC";
  }
  // if a season is selected we return all drivers with their team of the selected season
  else {
    $sql = "SELECT drivers.id ,first_name as firstName,  last_name as lastName, number, image, teams.short_name as team, teams.color as teamColor, $sort as filter
  FROM drivers
  INNER JOIN seasons ON seasons.driver_id = drivers.id
  INNER JOIN teams ON seasons.team_id = teams.id
  where status = 1
  GROUP BY drivers.id
  ORDER BY $sort $order, career_points DESC";
  }

  $stmt = connectToDB()->prepare($sql);
  $stmt->execute();

  $drivers = $stmt->fetchall(PDO::FETCH_OBJ);

  return $drivers;
}


function getDriver($id)
{
  $sql = "SELECT drivers.id ,concat(first_name, ' ' , last_name) as fullName, last_name, number, image, image_1, biography,
  teams.name as team, birthdate, 
  birthplace, grands_prix_entered, 
  drivers.world_championships, podiums, career_points, 
  nationality, country,
  GROUP_CONCAT(rankings.season) as seasons,
  GROUP_CONCAT(teams.short_name) as teamShort,
  GROUP_CONCAT(teams.name) as teamLong,
  GROUP_CONCAT(rankings.position) as position,
  GROUP_CONCAT(rankings.points) as points,
  GROUP_CONCAT(rankings.wins) as wins
  FROM drivers
  INNER JOIN rankings ON drivers.id = rankings.driver_id
  INNER JOIN teams ON rankings.team_id = teams.id
  WHERE drivers.id = :id
  GROUP BY drivers.id;
  ";
  $stmt = connectToDB()->prepare($sql);
  $stmt->execute(["id" => $id]);

  $driver = $stmt->fetch(PDO::FETCH_OBJ);

  if (!$driver) {
    return false;
  }

  return $driver;


}