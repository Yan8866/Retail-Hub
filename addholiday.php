<?php
require 'includes/database.php';
require 'includes/auth.php';

session_start();

if (!isLoggedIn()) {
    die("Unauthorized");
}

$conn = getDB();

// Handle POST request to add holiday (checks for existing holiday first)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['holidayDate']) && isset($_POST['holidayName'])) {
    $holidayDate = mysqli_real_escape_string($conn, $_POST['holidayDate']);
    $holidayName = mysqli_real_escape_string($conn, $_POST['holidayName']);

    // Check if holiday already exists
    $check_query = "SELECT * FROM holiday WHERE holiday_date = '$holidayDate' AND holiday_name = '$holidayName'";
    $check_result = mysqli_query($conn, $check_query);

    if (mysqli_num_rows($check_result) > 0) {
        // Holiday already exists
        echo "<script>alert('Holiday already exists!');</script>";
    } else {
        // Insert new holiday into database
        $insert_query = "INSERT INTO holiday (holiday_date, holiday_name) VALUES ('$holidayDate', '$holidayName')";
        $insert_result = mysqli_query($conn, $insert_query);

        if ($insert_result) {
            // Optionally send success response
            echo "<script>alert('Holiday added successfully!'); window.location.href = '" . $_SERVER['PHP_SELF'] . "';</script>";
        } else {
            // Handle error
            echo "Error: " . mysqli_error($conn);
        }
    }
}

// Fetch all_districts_assigned value
$cookieemployeeID = mysqli_real_escape_string($conn, $_SESSION['employeeID']);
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
            WHERE E.EmployeeID = '$cookieemployeeID'
        ) AS A ON D.DistrictNumber = A.DistrictNumber;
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
<!DOCTYPE html>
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
                <div class="title_name"><?php echo htmlspecialchars($cookieemployeeID); ?></div>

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
                                            <td><?php echo htmlspecialchars($holiday_row['holiday_date']); ?></td>
                                            <td><?php echo htmlspecialchars($holiday_row['holiday_name']); ?></td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>

                        <!-- Add Holiday Button -->
                        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#addHolidayModal">
                            Add Holiday
                        </button>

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

    <!-- Add Holiday Modal -->
    <div class="modal fade" id="addHolidayModal" tabindex="-1" role="dialog" aria-labelledby="addHolidayModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form id="addHolidayForm" method="post">
                    <div class="modal-header">
                        <h5 class="modal-title" id="addHolidayModalLabel">Add Holiday</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="holidayDate">Holiday Date</label>
                            <input type="date" class="form-control" id="holidayDate" name="holidayDate" required>
                        </div>
                        <div class="form-group">
                            <label for="holidayName">Holiday Name</label>
                            <input type="text" class="form-control" id="holidayName" name="holidayName" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Add Holiday</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>

</html>

<?php
// Close the database connection
mysqli_close($conn);
?>