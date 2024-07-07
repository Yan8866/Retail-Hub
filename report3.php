<?php
session_start();
require 'includes/database.php';
$conn = getDB();
$cookieuserID = $_COOKIE['UserID'];

//echo "Session ID: " . session_id() . "<br>";
//echo "User ID: " . $_COOKIE['UserID'] . "<br>";

require 'includes/updateauditlog.php';

// get the full name of the current user 
$sql = "SELECT P7.PID, P7.PName, P7.RetailPrice, 

               SUM(S7.Quantity) AS TotalNumSold, 

              /* calculate the total number of units sold at a discount */
               ( 
                  SELECT SUM(S1.Quantity) 
                  FROM sale S1 
                 JOIN product P1 ON S1.PID = P1.PID 
                 JOIN product_category PC1 ON P1.PID = PC1.PID 
                 WHERE P7.PID = P1.PID 
                 AND S1.SalePrice < P1.RetailPrice 
                 AND PC1.CategoryName = 'GPS' 
               ) AS NumSoldDis, 

             /* calculate the total number of units sold at a retail price */
               ( 
                SELECT SUM(S2.Quantity) 
                FROM sale S2 
                JOIN product P2 ON S2.PID = P2.PID 
                JOIN product_category PC2 ON P2.PID = PC2.PID 
                WHERE P7.PID = P2.PID 
                AND S2.SalePrice = P2.RetailPrice 
                AND PC2.CategoryName = 'GPS' 
               ) AS NumSoldRet, 

               SUM(S7.SalePrice * S7.Quantity) AS ActualRevenue, 

             /* calculate the predicted revenue had the product had never been discounted*/ 
               ( (
                 SELECT SUM(S3.Quantity) * 0.75 * P3.RetailPrice 
                 FROM sale S3 
                JOIN product P3 ON S3.PID = P3.PID 
                JOIN product_category PC3 ON P3.PID = PC3.PID 
                WHERE P7.PID = P3.PID 
                AND S3.SalePrice < P3.RetailPrice 
                AND PC3.CategoryName = 'GPS' 
               )     +    ( 
                            SELECT SUM(S4.Quantity) * P4.RetailPrice 
                            FROM sale S4 
                            JOIN product P4 ON S4.PID = P4.PID 
                            JOIN product_category PC4 ON P4.PID = PC4.PID 
                            WHERE P7.PID = P4.PID 
                            AND S4.SalePrice = P4.RetailPrice 
                            AND PC4.CategoryName = 'GPS' ) 
         )AS PredictedRevenue, 

         /* calculate the difference between the actual revenue and the predicted revenue */ 
          ( 
             SUM(S7.SalePrice * S7.Quantity)   -   
                  (   (
                        SELECT SUM(S5.Quantity) * 0.75 * P5.RetailPrice 
                         FROM sale S5 
                        JOIN product P5 ON S5.PID = P5.PID 
                        JOIN product_category PC5 ON P5.PID = PC5.PID 
                        WHERE P7.PID = P5.PID 
                        AND S5.SalePrice < P5.RetailPrice 
                        AND PC5.CategoryName = 'GPS')    +    (
                                   SELECT SUM(S6.Quantity) * P6.RetailPrice 
                                   FROM sale S6 
                                   JOIN product P6 ON S6.PID = P6.PID 
                                   JOIN product_category PC6 ON P6.PID = PC6.PID 
                                   WHERE P7.PID = P6.PID 
                                   AND S6.SalePrice = P6.RetailPrice 
                                   AND PC6.CategoryName = 'GPS') ) 
          ) AS Difference 

        FROM sale S7 
        JOIN product P7 ON S7.PID = P7.PID 
        JOIN product_category PC7 ON P7.PID = PC7.PID 
        WHERE PC7.CategoryName = 'GPS' 
        GROUP BY P7.PID, P7.PName, P7.RetailPrice 
        HAVING Difference > 200 OR Difference < -200
        ORDER BY Difference DESC;";

$result = mysqli_query($conn, $sql);
$rows = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>

<?php require 'includes/header.php'; ?>

<table>
  <caption> Report 3 - Actual vs Predicted Revenue for GPS units </caption> <br> <br>
  <thead>
    <tr>
      <th scope="col"> Product ID </th>
      <th scope="col"> Product Name </th>
      <th scope="col"> Retail Price </th>
      <th scope="col"> Total Number of Units Ever Sold </th>
      <th scope="col"> Total Number of Units Sold at a Discount </th>
      <th scope="col"> Total Number of Units Sold at Retail Price </th>
      <th scope="col"> Actual Revenue </th>
      <th scope="col"> Predicted Revenue </th>
      <th scope="col"> Difference </th>
    </tr>
  </thead>
  <tbody>
  <?php foreach ($rows as $row): ?>
    <tr>
      <th scope="row"> <?php echo $row["PID"] ?></th>
      <th scope="row"> <?php echo $row["PName"] ?></th>
      <td> <?php echo $row["RetailPrice"] ?></td>
      <td> <?php echo $row["TotalNumSold"] ?> </td>
      <td> <?php echo $row["NumSoldDis"] ?> </td>
      <td> <?php echo $row["NumSoldRet"] ?> </td>
      <td> <?php echo $row["ActualRevenue"] ?> </td>
      <td> <?php echo $row["PredictedRevenue"] ?> </td>
      <td> <?php echo $row["Difference"] ?> </td>
    </tr>
  <?php endforeach; ?> 
</table>

<?php require 'includes/footer.php'; ?>