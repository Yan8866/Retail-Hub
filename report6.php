<?php
error_reporting(E_ERROR | E_PARSE); // Show only errors
ini_set('display_errors', 0); // Do not display errors on the web page

session_start();
require 'includes/database.php';
$conn = getDB();
$cookieuserID = $_COOKIE['UserID'];
require 'includes/updateauditlog.php';

// create a drop down menu to choose a state
$sql1 = "SELECT DISTINCT DATE_FORMAT(SaleDate, '%Y%m') AS YearMonth 
         FROM sale
         ORDER BY YearMonth DESC ;"; 
$result1 = mysqli_query($conn, $sql1);  

if ($result1 === false) {
    echo mysqli_error($conn);
} else {
    $year_month = []; // Initialize an empty array to hold the state names
    while ($row = mysqli_fetch_assoc($result1)) {
        $year_month[] = $row['YearMonth']; // Append each state name to the array
    }
}
?>

<?php 
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $selected_yearmonth = trim($_POST['selected_yearmonth']); 
    //echo  $selected_yearmonth;
}   
?>

<!-- run Store Revenue by Year for the state the user chooses  -->
 
<?php require 'includes/header.php'; ?>

<div style="text-align:center">
    <form method="post" >
        <label class="drop_down" style="font-size: 25px;"> 
            Year/Month: <select class="drop_down" label="MonthYear" name="selected_yearmonth" style="font-size: 20px;">
        <option value="">--- Select ---</option>
        <?php foreach ($year_month as $key => $value) { ?>
                <option value="<?php echo $value; ?>"> 
                    <?php echo  $value ?>  
                </option>
                <?php } ?>   
            </select> 
        </label>
        <input class="drop_down" type="submit" value="Submit" style="font-size: 25px;"> <!-- Add submit button -->
    </form>
</div>


<?php
$sql2 = "SELECT CategoryName, DistrictNumber, MAX(UnitsSold) AS UnitsSold 
        FROM ( 
                SELECT P.CategoryName, ST.DistrictNumber, SUM(SA.Quantity) AS UnitsSold
                FROM sale SA 
                    JOIN product_category P ON SA.PID = P.PID 
                    JOIN store ST ON SA.StoreNumber = ST.StoreNumber 
                WHERE DATE_FORMAT(SaleDate, '%Y%m') = '$selected_yearmonth'
                GROUP BY P.CategoryName, ST.DistrictNumber 
             ) AS subquery 
        GROUP BY CategoryName, DistrictNumber 
        ORDER BY CategoryName;";

$result2 = mysqli_query($conn, $sql2);
$rows = mysqli_fetch_all($result2, MYSQLI_ASSOC);
?>

<table>
<caption> Report 6 - District with Highest Volume for each Category: <?php echo $selected_yearmonth?> </caption>
<thead>
    <tr>
    <th scope="col"> Category Name </th>
    <th scope="col"> District with Highest Volume </th>
    <th scope="col"> Number of Units Sold </th>
    </tr>
</thead>
<tbody>
<?php foreach ($rows as $row): ?>
    <tr>
    <th scope="row"> <?php echo $row["CategoryName"] ?></th>
    <th> <?php echo $row["DistrictNumber"] ?></th>
    <td> <?php echo $row["UnitsSold"] ?></td>
    </tr>
<?php endforeach; ?> 
</table>

<?php require 'includes/footer.php'; ?>

