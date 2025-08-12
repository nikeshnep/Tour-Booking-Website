
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin</title>
    <link rel="stylesheet" href="bookingsa.css">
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
            include("database.php");
            $sql = "SELECT * FROM bookings";
        $result = mysqli_query($conn,$sql);
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>".$row["bid"]."</td>";
                echo "<td>".$row["pname"]."</td>";
                echo "<td>".$row["price"]."</td>";
                echo "<td>".$row["booking_date"]."</td>";
                echo "<td>".$row["travel_date"]."</td>";
                echo "<td>".$row["status"]."</td>";
                echo "<td><button> <a href='database.php?cid=".$row["bid"]."'>Confirm</a></button>
                <button><a href='database.php?caid=".$row["bid"]."'>Cancel</a></button></td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='5'>No packages found</td></tr>";
        }
        ?>
    </table>
</body>
</html>