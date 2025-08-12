<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
$email = $_SESSION['user'];
include("database.php");
$email = mysqli_real_escape_string($conn, $email);
$sql = "SELECT * FROM bookings where email = '$email'";
$result = mysqli_query($conn, $sql);
if (!$result) {
    die('MySQL query error: ' . mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin</title>
    <link rel="stylesheet" href="bookingsu.css">
</head>
<body>
    <table border="1" style="border-collapse: collapse">
        <tr>
            <th>ID</th>
            <th>Package Name</th>
            <th>Price</th>
            <th>Booking Date</th>
            <th>Travelling Date</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
        <?php
                      if (mysqli_num_rows($result) > 0) {    
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>";
                    echo "<td>".$row["bid"]."</td>";
                    echo "<td>".$row["pname"]."</td>";
                    echo "<td>".$row["price"]."</td>";
                    echo "<td>".$row["booking_date"]."</td>";
                    echo "<td>".$row["travel_date"]."</td>";
                    echo "<td>".$row["status"]."</td>";
                   
                    if ($row["status"] == 'pending') {
                        echo "<td><button><a href='database.php?cauid=".$row["bid"]."'>Cancel</a></button></td>";
                    } else {
                        echo "<td></td>";
                    }
                    
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='7'>No bookings found of your.</td></tr>";
            }
            
            mysqli_close($conn);
        ?>
    </table>
</body>
</html>
