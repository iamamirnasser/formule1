<?php

require('ENV.php');
require('includes/db.inc.php');

if (isset($_GET["id"])) {
    $id = $_GET["id"];
    deleteById($id);
}
header("Location: index.php");
exit;
