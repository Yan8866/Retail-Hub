<?php

require 'includes/database.php';
session_start();

$conn = getDB();
$cookieuserID = $_COOKIE['UserID'];

$sql = "SELECT DateAndTime, EmployeeID, 
             CONCAT(UPPER(LEFT(LName,1)), LOWER(SUBSTRING(LName,2,LENGTH(LName))), ', ',  FName) AS FullName, 
             ReportViewed
        FROM employee NATURAL JOIN audit_log
        ORDER BY  DateAndTime DESC
        LIMIT 100;";

$result = mysqli_query($conn, $sql);

$rows = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>

<?php require 'includes/header.php'; ?>

<table>
  <caption> Audit Log </caption>
  <thead>
    <tr>
      <th scope="col"> DateAndTime </th>
      <th scope="col"> EmployeeID </th>
      <th scope="col"> FullName </th>
      <th scope="col"> ReportReviewed </th>
    </tr>
  </thead>
  <tbody>
  <?php foreach ($rows as $row): ?>
    <tr>
      <th scope="row"> <?php echo $row["DateAndTime"] ?></th>
      <td> <?php echo $row["EmployeeID"] ?></td>
      <td> <?php echo $row["FullName"] ?> </td>
      <td> <?php echo $row["ReportViewed"] ?>  </td>
    </tr>
  <?php endforeach; ?> 
</table>

<?php require 'includes/footer.php'; ?>