<?php

$hostname = "localhost";
$username = "root";
$password = "";
$dbname = "darcel_Couture";

// creating connection
$conn = mysqli_connect($hostname, $username, $password, $dbname);

// checking if its been connected

if(!$conn) {
    die('Connection failed' . mysqli_connect_error());
}