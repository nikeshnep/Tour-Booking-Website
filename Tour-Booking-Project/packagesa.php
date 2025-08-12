
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin</title>
    <link rel="stylesheet" href="packagesa.css">
</head>
<body>
    <button class="btn"><a href="add.php">Add Package</a></button>
    <table border="1" style="border-collapse: collapse">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Destination</th>
            <th>Price</th>
            <th>Duration</th>
            <th>Action</th>
        </tr>
        <?php
            include("database.php");
            $sql = "SELECT * FROM packages";
        $result = mysqli_query($conn,$sql);
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>".$row["pid"]."</td>";
                echo "<td>".$row["pname"]."</td>";
                echo "<td>".$row["destination"]."</td>";
                echo "<td>".$row["price"]."</td>";
                echo "<td>".$row["duration"]."</td>";
                echo "<td><button> <a href='update.php?uid=".$row["pid"]."'>Update</a></button>
                <button><a href='database.php?did=".$row["pid"]."'>Delete</a></button></td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='5'>No packages found</td></tr>";
        }
        ?>
    </table>
    
</body>
</html>