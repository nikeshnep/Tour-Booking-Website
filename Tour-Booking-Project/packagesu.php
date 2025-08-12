<?PHP
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tour package Booking System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php
            include("database.php");
            $sql = "SELECT * FROM packages";
            $result = mysqli_query($conn, $sql);
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $imagePath = $row["img_path"];
                    echo "<div class='card-box'>";
                    echo "<div class='card' style='background-image: url($imagePath);'>";
                    echo "<div class='package'>";
                    echo "<h2>" . $row["pname"] . "</h2>";
                    echo "<p><strong>Destination:</strong> " . $row["destination"] . "</p>";
                    echo "<p><strong>Price:</strong> RS." . $row["price"] . "</p>";
                    echo "<p><strong>Duration:</strong> " . $row["duration"] . "</p>";
                    $bookNow = isset($_SESSION['email']) ? "book_process.php" : "login.php";
                    echo "<a href='book.php?pid=".$row["pid"]."' class='btn'>Book Now</a>";
                    echo "</div>";
                    echo "</div>";
                    echo "</div>";
                }
            }
            mysqli_close($conn);
            ?>
</div>    
<script src="script.js"></script>
</body>
</html>