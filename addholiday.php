<?php
// File: special_privileges.php

include('lib/common.php');

// Check if user is logged in
if (!isset($_SESSION['email'])) {
    header('Location: login.php');
    exit();
}

// Fetch all_districts_assigned value
$employee_id = $_SESSION['employee_id']; // Assuming you have stored employee_id in session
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
            WHERE E.EmployeeID = $employee_id
        ) A ON D.DistrictNumber = A.DistrictNumber;
";

$result = mysqli_query($db, $query);

if ($result) {
    $row = mysqli_fetch_assoc($result);
    $all_districts_assigned = $row['all_districts_assigned']; // Assign the value
} else {
    array_push($error_msg, "Query failed: " . mysqli_error($db));
}

mysqli_close($db);

// HTML output starts here
?>
<html>

<head>
    <title>Special Privileges Page</title>
</head>

<body>
    <div id="main_container">
        <?php include("lib/menu.php"); ?>

        <div class="center_content">
            <div class="center_left">
                <div class="title_name"><?php print $user_name; ?></div>

                <div class="features">
                    <div class="profile_section">
                        <div class="subtitle">User Actions</div>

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