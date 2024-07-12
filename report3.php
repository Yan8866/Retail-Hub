<?php
require 'includes/database.php';
require 'includes/auth.php';

session_start();

if (!isLoggedIn()) {
    die("Unauthorized");
}

$conn = getDB();
$cookieuserID = $_COOKIE['UserID'];
?>

<html>
<head>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
    <link rel="stylesheet" href="css/modal.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
</head>

<body>
    <div id="main_container">
        <div class="center_content">
            <div class="center_left">
                <div class="features">
                    <div class="profile_section p-5">
                        <h1>Report 3: Actual versus Predicted Revenue for GPS units</h1>
                        <table class="table">
                            <thead>
                                <tr>
                                    <th class="heading">Product ID</th>
                                    <th class="heading">Product Name</th>
                                    <th class="heading">Retail Price</th>
                                    <th class="heading">Total Units Sold at Discount Price</th>
                                    <th class="heading">Total Units Sold at Retail Price</th>
                                    <th class="heading">Predicted Revenue</th>
                                    <th class="heading">Predicted vs Actual Revenue</th>

                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $sql = "SELECT CategoryName, COUNT(DISTINCT PID) AS NumOfProd, \n"
                                    . "COUNT(DISTINCT Manufacturer) AS NumofManu, AVG(RetailPrice) AS AvgPrice \n"
                                    . "FROM product NATURAL JOIN product_category"
                                    . "GROUP BY  CategoryName\n"
                                    . "ORDER BY  CategoryName\n";

                                $result = mysqli_query($conn, $sql);
                                if (!empty($result) && (mysqli_num_rows($result) == 0)) {
                                    array_push($error_msg,  "SELECT ERROR: <br>" . __FILE__ . " line:" . __LINE__);
                                }
                                if ($result === false) {
                                    echo mysqli_error($conn);
                                    return;
                                }
                                while ($row = mysqli_fetch_array($result, MYSQLI_ASSOC)) {
                                    echo "<tr>";
                                    echo "<td>{$row['CategoryName']}</td>";
                                    echo "<td>{$row['NumofProd']}</td>";
                                    echo "<td>{$row['NumofManu']}</td>";
                                    echo "<td>{$row['AvgPrice']}</td>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        <div class="clear"></div>
        </div>
    </div>
</body>
</html>