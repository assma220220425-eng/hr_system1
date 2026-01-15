<?php
// make including to db file 
session_start();
include "db.php";

$username = $_POST['username'];
$password = $_POST['password'];

// Retrieve the data from database
$query = "SELECT * FROM users WHERE username='$username' AND password='$password'";
$result = mysqli_query($conn, $query);

// If the query and connection are true ,the user will go to dashboard
if (mysqli_num_rows($result) == 1) {
    $user = mysqli_fetch_assoc($result);

    $_SESSION['username'] = $user['username'];
    $_SESSION['role'] = $user['role'];

    header("Location: dashboard.php");
} else {
    echo "Invalid username or password";
}
?>
