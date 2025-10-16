<?php

$host = "localhost";
$user = "root";
$pass = "";
$db = "feane_db";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("connection failed");
}

?>