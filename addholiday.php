<?php
require 'includes/database.php';
require 'includes/auth.php';

session_start();

if (!isLoggedIn()) {
    die("Unauthorized");
}

$conn = getDB();

// Fetch all_districts_assigned value
$cookieuserID = $_SESSION['UserID'];
$query = "
    SELECT 
        CASE 
            WHEN COUNT(DISTINCT D.DistrictNumber) = COUNT(A.DistrictNumber) THEN 1 
            ELSE 0 
        END AS all_districts_assigned
    FROM 
        District D
    LEFT JOIN 
        (
            SELECT DISTINCT DistrictNumber
            FROM Assigned A
            INNER JOIN Employee E ON A.EmployeeID = E.EmployeeID
            WHERE E.EmployeeID = $cookieuserID
        ) A ON D.DistrictNumber = A.DistrictNumber;
";

$result = mysqli_query($conn, $query);

if ($result) {
    $row = mysqli_fetch_assoc($result);
    $all_districts_assigned = $row['all_districts_assigned']; // Assign the value
} else {
    array_push($error_msg, "Query failed: " . mysqli_error($conn));
}

// Fetch holiday data
$holiday_query = "SELECT holiday_date, holiday_name FROM holiday";
$holiday_result = mysqli_query($conn, $holiday_query);

if (!$holiday_result) {
    array_push($error_msg, "Holiday query failed: " . mysqli_error($conn));
}

// HTML output starts here
?>
<html>

<head>
    <title>Special Privileges Page</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
    <link rel="stylesheet" href="css/modal.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
</head>

<body>
    <div id="main_container">
        <?php include("lib/menu.php"); ?>

        <div class="center_content">
            <div class="center_left">
                <div class="title_name"><?php echo $cookieuserID; ?></div>

                <div class="features">
                    <div class="profile_section">
                        <div class="subtitle">User Actions</div>

                        <!-- Holiday Table -->
                        <div class="profile_section p-5">
                            <h1>Holiday List</h1>
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th class="heading">Holiday Date</th>
                                        <th class="heading">Holiday Name</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($holiday_row = mysqli_fetch_array($holiday_result, MYSQLI_ASSOC)) { ?>
                                        <tr>
                                            <td><?php echo $holiday_row['holiday_date']; ?></td>
                                            <td><?php echo $holiday_row['holiday_name']; ?></td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>

                        <!-- Check if the user has special privileges -->
                        <?php if ($all_districts_assigned == 1) : ?>
                            <a href="special_action.php" class="fancy_button">Special Action</a>
                        <?php else : ?>
                            <p>You do not have the required privileges to perform this action.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <?php include("lib/error.php"); ?>

            <div class="clear"></div>
        </div>

        <?php include("lib/footer.php"); ?>
    </div>
</body>

</html>

<?php
// Close the database connection
mysqli_close($conn);
?>