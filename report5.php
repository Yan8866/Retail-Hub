<?php
error_reporting(E_ERROR | E_PARSE); // Show only errors
ini_set('display_errors', 0); // Do not display errors on the web page

session_start();
require 'includes/database.php';
$conn = getDB();
$cookieuserID = $_COOKIE['UserID'];
require 'includes/updateauditlog.php';

// create a drop down menu to choose a state
$sql1 = "SELECT DISTINCT StateName FROM city;"; 
$result1 = mysqli_query($conn, $sql1);  

if ($result1 === false) {
    echo mysqli_error($conn);
} else {
    $states = []; // Initialize an empty array to hold the state names
    while ($row = mysqli_fetch_assoc($result1)) {
        $states[] = $row['StateName']; // Append each state name to the array
    }
}

$selected_state = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $selected_state = trim($_POST['selected_state']); 
    //echo  $selected_state;
}   
?>

<!-- run Store Revenue by Year for the state the user chooses  -->
 
<?php
$sql2 = "SELECT StoreNumber, CityName, YEAR(SaleDate) AS TheYear,

               (SELECT SUM(DiscountPrice * Quantity)
                FROM sale S1 NATURAL JOIN discount D1 NATURAL JOIN store ST1
                WHERE D1.DiscountedDate = S1.SaleDate
                AND ST1.StateName = ST3.StateName
                ) 
               + 
               (SELECT SUM(RetailPrice * Quantity)
                FROM sale S2 NATURAL JOIN product P NATURAL JOIN discount D2 NATURAL JOIN store ST2
                WHERE  S2.SaleDate != D2.DiscountedDate
                AND ST2.StateName = ST3.StateName)  AS Revenue

        FROM Store ST3 NATURAL JOIN  Sale S3
        WHERE ST3.StateName = '$selected_state'
        GROUP BY StoreNumber, TheYear
        ORDER BY  TheYear,  Revenue DESC;";

$result2 = mysqli_query($conn, $sql2);
$rows = mysqli_fetch_all($result2, MYSQLI_ASSOC);
?>

<?php require 'includes/header.php'; ?>

<div style="text-align:center">
    <form method="post" >
        <label for="state" class="drop_down" style="font-size: 25px;"> 
            State: <select class="drop_down" label="State" name="selected_state" style="font-size: 20px;" >
        <option value="">--- Select ---</option>
        <?php foreach ($states as $key => $value) { ?>
                <option value="<?php echo $value; ?>"> 
                    <?php echo  $value ?>  
                </option>
                <?php } ?>   
            </select> 
        </label>
        <input class="drop_down" type="submit" id = "state" value="Submit" style="font-size: 20px;"> <!-- Add submit button -->
    </form>
</div>

<table>
<caption> Report 5 - Store Revenue by Year: <?php echo $selected_state?>  </caption> <br> <br>
<thead>
    <tr>
    <th scope="col"> Store ID </th>
    <th scope="col"> City Name </th>
    <th scope="col"> The Year </th>
    <th scope="col"> Total Revenue </th>
    </tr>
</thead>
<tbody>
<?php foreach ($rows as $row): ?>
    <tr>
    <th scope="row"> <?php echo $row["StoreNumber"] ?></th>
    <td> <?php echo $row["CityName"] ?></td>
    <td> <?php echo $row["TheYear"] ?> </td>
    <td> <?php echo $row["Revenue"] ?> </td>
    </tr>
<?php endforeach; ?> 
</table>

<?php require 'includes/footer.php'; ?>

