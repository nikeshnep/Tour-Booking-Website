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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
<body>
    <div class="header">
        <nav class="navbar">
        <img src="logo.png" class="logo"/>
            <ul class="nav" id="navs">
            <li><a href="home.php">Home</a></li>
            <li><a href="aboutUs.php">About Us</a></li>
            <li><a href="package.php">Packages</a></li>
            <li><a href='login.php' class='login'>Log In</a></li>
            </ul>
            <div class="menu-btn" onclick="toggleMenu()">
                <div class="btn-line"></div>
                <div class="btn-line"></div>
                <div class="btn-line"></div>
            </div>
        </nav>
</div>
<div class="card-box">
<h2>Our Packages</h2>
    <div class="card">
        <img src="pic3.png">
        <div class="package">
            <h3>Family Package</h3>
            <p>Three Day</p>
            <p>Price: Rs.5000</p>
        </div>
    </div>
    <div class="card">
        <img src="pic3.jpg">
        <div class="package">
            <h3>One Day Package</h3>
            <p>Price: Rs.5000</p>
        </div>
    </div>
    <div class="card">
        <img src="pic4.jpg">
        <div class="package">
            <h3>Holiday Package</h3>
            <p>One Week</p>
            <p>Price: Rs.15000</p>
        </div>
    </div>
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
                    echo "<p><strong>Price:</strong> Rs." . $row["price"] . "</p>";
                    echo "<p><strong>Duration:</strong> " . $row["duration"] . "</p>";
                    $bookNow = isset($_SESSION['email']) ? "book_process.php" : "login.php";
                    echo "<a href='$bookNow' class='btn'>Book Now</a>";
                    echo "</div>";
                    echo "</div>";
                    echo "</div>";
                }
            }
            mysqli_close($conn);
            ?>
</div>    
    <section class="footer">
        <div class="box-container">
            <div class="box">
            <h3>Contact Info</h3>
            <a href="#"><i class="fas fa-phone"></i>+977-9856432367</a>
            <a href="#"> <i class="fas fa-phone"></i>+977-9746577322</a>
            <a href="#"> <i class="fas fa-envelope"></i>travel11@gmail.com</a>
        </div>
        <div class="box">
            <h3>Quick Links</h3>
            <a href="Home.php"> <i class="fas fa-angle-right"></i>Home</a>
            <a href="aboutUs.php"> <i class="fas fa-angle-right"></i>About Us</a>
            <a href="package.php"> <i class="fas fa-angle-right"></i>Packages</a>
        </div>
        <div class="box">
            <h3>Destinations</h3>
            <a href="#"> <i class="fas fa-angle-right"></i>Mustang</a>
            <a href="#"> <i class="fas fa-angle-right"></i>Pokhara</a>
            <a href="#"> <i class="fas fa-angle-right"></i>Kathmandu Valley</a>
            <a href="#"> <i class="fas fa-angle-right"></i>Ghandruk</a>
        </div>
        <div class="box">
            <h3>Follow Us</h3>
            <a href="#"> <i class="fab fa-facebook"></i>Facebook</a>
            <a href="#"> <i class="fab fa-instagram"></i>Instagram</a>
            <a href="#"> <i class="fab fa-twitter"></i>Twitter</a>
        </div>
    </div>
    <div class="copy">Copyright@ <span>www.travel.com2024,</span>All rights reserved. </div>
</section>
<script src="script.js"></script>
</body>
</html>