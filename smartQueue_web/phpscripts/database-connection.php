<?php
// Localhost
$dbhost = "localhost";
$dbuser = "root";
$dbpass = "";
$dbname = "smart_queue_db";

if (!$con = mysqli_connect($dbhost, $dbuser, $dbpass, $dbname)) {
    die("failed to connect!");
}