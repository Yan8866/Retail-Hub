<?php
require 'includes/header.php'; 
require 'includes/database.php';
session_start();
$conn = getDB();
$cookieuserID = $_COOKIE['UserID'];

// Select information about all the holidays in the database  
$sql1 = "SELECT HDate AS HolidayDate, HName AS HolidayName, AddedByEID 
        FROM holiday
        ORDER BY HDate DESC;";

$result1 = mysqli_query($conn, $sql1);

$rows = mysqli_fetch_all($result1, MYSQLI_ASSOC);
?>

<table>
    <caption> Holidays </caption>
    <thead>
        <tr>
            <th scope="col"> HolidayDate </th>
            <th scope="col"> HolidayName </th>
            <th scope="col"> AddedByEID </th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($rows as $row): ?>
        <tr>
            <th scope="row"> <?php echo $row["HolidayDate"] ?></th>
            <td> <?php echo $row["HolidayName"] ?></td>
            <td> <?php echo $row["AddedByEID"] ?> </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<h2 style="color: #24527a; font-size: 2em; text-align: center;">Add Holiday</h2>

<form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
    <div style="text-align:center">
        <label for="hname" style="font-size: 20px;">Holiday Name</label>
        <input name="hname" id="hname" placeholder="Holiday name" style="font-size: 20px;">
    </div>

    <div style="text-align:center">
        <label for="hdate" style="font-size: 20px;">Holiday Date</label>
        <input type="date" name="hdate" id="hdate" style="font-size: 20px;">
    </div>
    <div style="text-align:center">
        <button type="submit" name="add_holiday" style="font-size: 20px;">Add</button>
    </div>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_holiday'])) {
    $HolidayName = trim($_POST['hname']);
    $HolidayDate = trim($_POST['hdate']);

    if ($HolidayName && $HolidayDate) {
        $stmt = $conn->prepare("INSERT INTO holiday(HDate, HName, AddedByEID) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $HolidayDate, $HolidayName, $cookieuserID);

        if ($stmt->execute()) {
            echo "New record created successfully";
            header("Location: " . $_SERVER['PHP_SELF']);
            exit();
        } else {
            echo "Error: " . $stmt->error;
        }

        $stmt->close();
    }
}
?>

<h2 style="color: #24527a; font-size: 2em; text-align: center;">Delete Holiday</h2>

<form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
    <div style="text-align:center">
        <label for="dhname" style="font-size: 20px;">Holiday Name</label>
        <input name="dhname" id="dhname" placeholder="Holiday name" style="font-size: 20px;">
    </div>

    <div style="text-align:center">
        <label for="dhdate" style="font-size: 20px;">Holiday Date</label>
        <input type="date" name="dhdate" id="dhdate" style="font-size: 20px;">
    </div>
    <div style="text-align:center">
        <button type="submit" name="delete_holiday" style="font-size: 20px;">Delete</button>
    </div>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete_holiday'])) {
    $DHolidayName = trim($_POST['dhname']);
    $DHolidayDate = trim($_POST['dhdate']);

    if ($DHolidayDate) {
        $stmt = $conn->prepare("DELETE FROM holiday WHERE HDate = ?");
        $stmt->bind_param("s", $DHolidayDate);

        if ($stmt->execute()) {
            echo "Record deleted successfully";
            header("Location: " . $_SERVER['PHP_SELF']);
            exit();
        } else {
            echo "Error deleting record: " . $stmt->error;
        }

        $stmt->close();
    }
    }
?>

<?php require 'includes/footer.php'; ?>