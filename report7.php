<?php
session_start();
require 'includes/database.php';
$conn = getDB();
$cookieuserID = $_COOKIE['UserID'];
require 'includes/updateauditlog.php';

// get the full name of the current user 
$sql = "SELECT YEAR(SaleDate) AS TheYear, 
               CASE WHEN PopulationSize < 3700000 THEN 'Small'
                    WHEN PopulationSize >= 3700000 AND  PopulationSize < 6700000 THEN 'Medium'
                    WHEN PopulationSize >= 6700000 AND  PopulationSize < 9000000 THEN 'Large'
                    WHEN PopulationSize >= 9000000 THEN 'ExtraLarge'
                    END AS CitySize,
                AVG(SalePrice * Quantity) AS AvgRevenue 
        FROM sale SA, store ST, city C
        WHERE SA.StoreNumber = ST.StoreNumber AND ST.CityName = C.CityName 
                    AND ST.StateName = C.StateName  
        GROUP BY TheYear, CitySize
        ORDER BY TheYear, PopulationSize;";

$result = mysqli_query($conn, $sql);

$rows = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>

<?php require 'includes/header.php'; ?>

<table>
  <caption> Report 7 - Revenue by Population </caption> <br> <br>
  <thead>
    <tr>
      <th scope="col"> The Year </th>
      <th scope="col"> City Size </th>
      <th scope="col"> Average Revenue </th>
    </tr>
  </thead>
  <tbody>
  <?php foreach ($rows as $row): ?>
    <tr>
      <th scope="row"> <?php echo $row['TheYear'] ?></th>
      <td> <?php echo $row['CitySize'] ?></th>
      <td> <?php echo $row['AvgRevenue'] ?></td>
    </tr>
  <?php endforeach; ?> 
</table>

<?php require 'includes/footer.php'; ?>