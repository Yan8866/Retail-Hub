<?php
require 'includes/database.php';
require 'includes/url.php';
session_start();
$conn = getDB();
?>

<!DOCTYPE html>
<html>
<head>
    <title>BuzzBuy Data Warehouse</title>
    <meta charset="utf-8">
</head>
<body>

<h1>BuzzBuy Data Warehouse</h1>
<h2>Login</h2>
<form method="post">
    <fieldset>
        <legend>Login</legend>
        <div> employeeID: 
            <input name="employeeID" type="text" placeholder = "7 digits" required>  
        </div>
        <div>  password: <input name="password" type="password" placeholder = "SSN last four digits-Lastname" required> </div>
        <button>Submit</button>
    </fieldset>
</form>

<?php

$employeeID = '';
$password = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $employeeID = $_POST["employeeID"]; 
    $password = $_POST["password"];
    echo $employeeID. ", ". $password;
}                    // get employeeID and password from the user 

// check the employeeID the user typed is actually stored in the employee table
$sql1 = "SELECT EmployeeID FROM employee; ";
$result1 = mysqli_query($conn, $sql1);
if ($result1 === false) {
echo mysqli_error($conn);
} else {
    $employeeid = []; // Initialize an empty array to hold the employeeID
    while ($row = mysqli_fetch_assoc($result1)) {
        $employeeid[] = $row['EmployeeID'];
        //var_dump($employeeid);
}
}

// get the user password from the database 
$sql2 = "SELECT CONCAT(SUBSTRING(SSN,5,4), '-', UPPER(LEFT(LName,1)), LOWER(SUBSTRING(LName,2,LENGTH(LName)))) AS password
         FROM employee 
         WHERE EmployeeID = $employeeID; ";

$result2 = mysqli_query($conn, $sql2);

if ($result2 === false) {
echo mysqli_error($conn);
} else {
$passwordg = mysqli_fetch_all($result2)[0][0];
//echo $passwordg; 
}

//validate the employeeID and password 

if (in_array($employeeID, $employeeid) && $password == $passwordg) {
    $_SESSION['is_logged_in'] = true;
    $_SESSION['employeeID'] = $employeeID;
    setcookie("UserID", $employeeID, time() + 60 * 60 * 24 * 2, '/');
    // echo $_COOKIE["UserID"];
    redirect('/');   //redirect to the index page
} else {
    echo "EmployeeID or password is incorrect. Please try again.";
} 
?>



