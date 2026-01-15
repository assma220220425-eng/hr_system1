<?php
//make include to db file//
include "db.php";
//make variables(employees data)//
$name = $_POST['name'];
$position = $_POST['position'];
$salary = $_POST['salary'];

//insering the employees data in db//
$query = "INSERT INTO employees (name, position, salary)
          VALUES ('$name', '$position', '$salary')";

//If the query and connection are true,it wil go to vie employee page//
if (mysqli_query($conn, $query)) {
    header("Location: view_employees.php");
} else {
    echo "Error: " . mysqli_error($conn);
}
?>

