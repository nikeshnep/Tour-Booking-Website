<?PHP
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="manage.css">
</head>
<body>
<table border="1" style="border-collapse: collapse">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Password</th>
        </tr>
        <?php
            include("database.php");
            $sql = "SELECT * FROM user_detail";
        $result = mysqli_query($conn,$sql);
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>".$row["id"]."</td>";
                echo "<td>".$row["name"]."</td>";
                echo "<td>".$row["email"]."</td>";
                echo "<td>".$row["phone"]."</td>";
                echo "<td>".$row["password"]."</td>";
                echo "<td><button> <a href='userupdate.php?hid=".$row["id"]."'>Update</a></button>
                <button><a href='database.php?gid=".$row["id"]."'>Delete</a></button></td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='5'>No user found</td></tr>";
        }
        ?>
    </table>
</body>
</html>