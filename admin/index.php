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
    <div class="container">
        <header
            class="d-flex flex-wrap align-items-center justify-content-center justify-content-md-between py-3 mb-4 border-bottom">
            <a href="#"
                class="d-flex align-items-center mb-3 mb-md-0 me-md-auto link-body-emphasis text-decoration-none">
                <span class="fs-4">Formule 1</span>
            </a>

            <ul class="nav col-12 col-md-auto mb-2 justify-content-center mb-md-0">
                <li><a href="#" class="nav-link px-2 link-secondary">Drivers</a></li>
                <li><a href="#" class="nav-link px-2">Teams</a></li>
                <li><a href="#" class="nav-link px-2">Seasons</a></li>
                <li><a href="#" class="nav-link px-2">Raking</a></li>
            </ul>

            <div class="col-md-3 text-end">
                <p class>Welcome,
                    <?= $_SESSION['username']; ?>
                </p>
                <a href="logout.php">
                    <button type="button" class="btn btn-primary">Log out</button>
                </a>
            </div>
        </header>
    </div>


    <table class="table table-striped">
        <thead>
            <tr>
                <th scope="col">id</th>
                <th scope="col">Name</th>
                <th scope="col">Abbr</th>
                <th scope="col">Number</th>
                <th scope="col">Nationality</th>
                <th scope="col">Country</th>
                <th scope="col">Birthdate</th>
                <th scope="col">Birthplace</th>
                <th scope="col">GP entered</th>
                <th scope="col">Championships</th>
                <th scope="col">Podiums</th>
                <th scope="col">Career points</th>
                <th scope="col"></th>
                <th scope="col"></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($drivers as $driver): ?>
                <tr>
                    <th scope="row">
                        <?= $driver->id ?>
                    </th>

                    <td>
                        <?= $driver->name ?>
                    </td>
                    <td>
                        <?= $driver->abbr ?>
                    </td>
                    <td>
                        <?= $driver->number ?>
                    </td>
                    <td>
                        <?= $driver->nationality ?>
                    </td>
                    <td>
                        <?= $driver->country ?>
                    </td>
                    <td>
                        <?= $driver->birthdate ?>
                    </td>
                    <td>
                        <?= $driver->birthplace ?>
                    </td>
                    <td>
                        <?= $driver->grands_prix_entered ?>
                    </td>
                    <td>
                        <?= $driver->world_championships ?>
                    </td>
                    <td>
                        <?= $driver->podiums ?>
                    </td>
                    <td>
                        <?= $driver->career_points ?>
                    </td>
                    <td>
                        <a type="button" class="btn btn-outline-danger">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                class="bi bi-trash" viewBox="0 0 16 16">
                                <path
                                    d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0z">
                                </path>
                                <path
                                    d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4zM2.5 3h11V2h-11z">
                                </path>
                            </svg>
                        </a>
                    </td>
                    <td>
                        <a type="button" class="btn btn-outline-primary">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                class="bi bi-pen" viewBox="0 0 16 16">
                                <path
                                    d="m13.498.795.149-.149a1.207 1.207 0 1 1 1.707 1.708l-.149.148a1.5 1.5 0 0 1-.059 2.059L4.854 14.854a.5.5 0 0 1-.233.131l-4 1a.5.5 0 0 1-.606-.606l1-4a.5.5 0 0 1 .131-.232l9.642-9.642a.5.5 0 0 0-.642.056L6.854 4.854a.5.5 0 1 1-.708-.708L9.44.854A1.5 1.5 0 0 1 11.5.796a1.5 1.5 0 0 1 1.998-.001m-.644.766a.5.5 0 0 0-.707 0L1.95 11.756l-.764 3.057 3.057-.764L14.44 3.854a.5.5 0 0 0 0-.708l-1.585-1.585z">
                                </path>
                            </svg>
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>


</body>

</html>