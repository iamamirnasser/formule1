<?php
require("../ENV.php");
require("db.inc.php");
require("api.inc.php");

function callDrivers()
{
    for ($i = 1; $i <= 5; $i++) {
        $driver = callAPI($i, "drivers");
        file_put_contents("drivers/driver" . $i . ".json", json_encode($driver));
        sleep(10);
    }
}
function callTeams()
{
    for ($i = 1; $i <= 18; $i++) {
        $driver = callAPI($i, "teams");
        file_put_contents("teams/team" . $i . ".json", json_encode($driver));
        sleep(10);
    }
}
function callRakings()
{
    for ($i = 2003; $i <= 2012; $i++) {
        $ranking = callApiranking($i);
        file_put_contents("rankings/ranking" . $i . ".json", json_encode($ranking));
        sleep(10);
    }
}

function storeDrivers()
{
    for ($i = 1; $i <= 103; $i++) {
        $driver = file_get_contents("drivers/driver" . $i . ".json");
        $driver = json_decode($driver);
        if ($driver != null) {
            $ch = curl_init($driver->image);
            $fp = fopen("../images/drivers/driver_" . explode(" ", $driver->name)[0] . "_" . explode(" ", $driver->name)[1] . ".png", 'wb');
            curl_setopt($ch, CURLOPT_FILE, $fp);
            curl_setopt($ch, CURLOPT_HEADER, 0);
            curl_exec($ch);
            curl_close($ch);
            fclose($fp);
            $tokens = [
                "firstname" => explode(" ", $driver->name)[0],
                "lastname" => explode(" ", $driver->name)[1],
                "abbr" => $driver->abbr,
                "image" => "https://formule1.s12.syntradeveloper.be/images/drivers/driver_" . explode(" ", $driver->name)[0] . "_" . explode(" ", $driver->name)[1] . ".png",
                "nationality" => $driver->nationality,
                "country" => $driver->country->name,
                "birthdate" => $driver->birthdate,
                "birthplace" => $driver->birthplace,
                "number" => $driver->number,
                "grands_prix_entered" => $driver->grands_prix_entered,
                "world_championships" => $driver->world_championships,
                "podiums" => $driver->podiums,
                "career_points" => $driver->career_points,
            ];
            insertDriver($tokens);
        }
    }
}
function storeTeams()
{
    for ($i = 1; $i <= 18; $i++) {
        $team = file_get_contents("teams/team" . $i . ".json");
        $team = json_decode($team);
        if ($team != null) {
            $ch = curl_init($team->logo);
            $fp = fopen("../images/teams/team_" . $team->name . ".png", 'wb');
            curl_setopt($ch, CURLOPT_FILE, $fp);
            curl_setopt($ch, CURLOPT_HEADER, 0);
            curl_exec($ch);
            curl_close($ch);
            fclose($fp);
            $tokens = [
                "name" => $team->name,
                "logo" => "https://formule1.s12.syntradeveloper.be/images/teams/team" . str_replace(" ", "_", $team->name) . ".png",
                "base" => $team->base,
                "first_team_entry" => $team->first_team_entry,
                "world_championships" => $team->world_championships,
                "pole_positions" => $team->pole_positions,
                "fastest_laps" => $team->fastest_laps,
                "president" => $team->president,
                "director" => $team->director,
                "technical_manager" => $team->technical_manager,
                "chassis" => $team->chassis,
                "engine" => $team->engine,
                "tyres" => $team->tyres
            ];
            insertTeam($tokens);
        }
    }
}
function storeSeason()
{
    for ($i = 1; $i <= 103; $i++) {
        $driver = file_get_contents("drivers/driver" . $i . ".json");
        $driver = json_decode($driver);
        if ($driver != null) {
            $driverId = getDriverID($driver->name);
            if (count($driver->teams) != 0) {
                foreach ($driver->teams as $season) {
                    $teamId = getTeamID($season->team->name);
                    $tokens = [
                        "season" => $season->season,
                        "driverID" => $driverId,
                        "teamID" => $teamId,
                    ];
                    insertSeason($tokens);
                }
            }
        }

    }
}
function storeRakig()
{
    for ($i = 2011; $i <= 2023; $i++) {
        $rankings = file_get_contents("rankings/ranking" . $i . ".json");
        $rankings = json_decode($rankings);
        foreach ($rankings as $ranking) {
            $driverId = getDriverID($ranking->driver->name);
            $teamId = getTeamID($ranking->team->name);
            $tokens = [
                "position" => $ranking->position,
                "points" => $ranking->points,
                "wins" => $ranking->wins,
                "behind" => $ranking->behind,
                "season" => $ranking->season,
                "driver_id" => $driverId,
                "team_id" => $teamId,
            ];
            insertRanking($tokens);
        }

    }
}

// callDrivers();
// callTeams();
// callRakings();
// storeDrivers();
// storeSeason();
// storeTeams();
// storeRakig();




