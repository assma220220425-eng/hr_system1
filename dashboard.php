<?php
// Creating session and ensuring if the session contains data ,then he will go to login page
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
}
?>

<!-- craeing Welcome sentence -->
<h2>Welcome <?php echo $_SESSION['username']; ?></h2>
<p>Your role: <?php echo $_SESSION['role']; ?></p>

<!-- links to add_employee and view_employee pages -->
<a href="add_employee.php">Add Employee</a><br>
<a href="view_employees.php">View Employees</a>
