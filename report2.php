<?php
require 'includes/database.php';
$conn = getDB();
$cookieuserID = $_COOKIE['UserID']; 

// get the full name of the current user 
$sql = "SELECT CategoryName, COUNT(DISTINCT PID) AS NumOfProd, 
               COUNT(DISTINCT Manufacturer) AS NumOfManu, AVG(RetailPrice) AS AvgPrice
        FROM product NATURAL JOIN product_category
        GROUP BY CategoryName
        ORDER BY CategoryName; ";

$result = mysqli_query($conn, $sql);
$rows = mysqli_fetch_all($result, MYSQLI_ASSOC);

// Capture the report name from the URL
$ReportViewed = isset($_GET['report']) ? $_GET['report'] : '';
echo $ReportViewed; 

// Record the report name as needed (e.g., in the database, session, log file)
if ($ReportViewed) {
    // Store the report name in the session
    $_SESSION['last_viewed_report'] = $ReportViewed;

    // Save the report name to the database with error checking
    $stmt = $conn->prepare("INSERT INTO audit_log (DateAndTime, ReportViewed, EmployeeID) 
                           VALUES (CURRENT_TIMESTAMP(), ?, ?)");
    if ($stmt) {
        $stmt->bind_param("ss", $ReportViewed, $cookieuserID);

        if ($stmt->execute()) {
            echo "Record added to audit_log successfully";
        } else {
            echo "Error executing query: " . $stmt->error;
        }

        $stmt->close();
    } else {
        echo "Error preparing query: " . $conn->error;
    }
} else {
    echo "No report name provided in URL";
} 
?>

<?php require 'includes/header.php'; ?>

<table>
  <caption> Report 2 - Category Report </caption> <br> <br>
  <thead>
    <tr>
      <th scope="col"> Category Name </th>
      <th scope="col"> Total Number of Products </th>
      <th scope="col"> Total Number of Manufacturers </th>
      <th scope="col"> Average Retail Price </th>
    </tr>
  </thead>
  <tbody>
  <?php foreach ($rows as $row): ?>
    <tr>
      <th scope="row"> <?php echo $row["CategoryName"] ?></th>
      <th scope="row"> <?php echo $row["NumOfProd"] ?></th>
      <td> <?php echo $row["NumOfManu"] ?></td>
      <td> <?php echo $row["AvgPrice"] ?> </td>
    </tr>
  <?php endforeach; ?> 
</table>

<?php require 'includes/footer.php'; ?>