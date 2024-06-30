<?php

$db_host = "localhost";
$db_user = "team011";
$bd_pass = "gatech";
$db_name = "cs6400_su24_team011";

$conn = mysqli_connect($db_host, $db_user, $bd_pass, $db_name,);

if (mysqli_connect_error ()) {
   echo mysqli_connect_error ();
   exit;
}

// echo "Connected successfully.";

$sql = "SELECT CONCAT(SUBSTRING(SSN,5,4), '-', UPPER(LEFT(LName,1)), LOWER(SUBSTRING(LName,2,LENGTH(LName)))) AS password
        FROM employee 
        WHERE EmployeeID = '0010427'; ";

$result = mysqli_query($conn, $sql);

if ($result === false) {
    echo mysqli_error($conn);
} else {
    $password = mysqli_fetch_all($result)[0][0];
    echo $password;
}

