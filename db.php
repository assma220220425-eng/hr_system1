<?php
$host = "localhost";
$user = "root";
$password = "";
$dbname = "hr_system";

// Make connection with database
$conn = mysqli_connect($host, $user, $password, $dbname);

//When the db connection fails
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>