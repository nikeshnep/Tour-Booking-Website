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
    <img src="pic2.jpg" class="custom-image">
        <div class="box1">
            <h1 style="text-align: center">Travel</h1>
            <p>Travel is one of the best and the renowned names in the travel industry in the current time. We are one of the finest destinationexperts all over the country. With our wide range of travel services andopportunities that are for everyone. No matter what your age is, no matter whattype of trips do you prefer, we have everything that suits your comfort. Thereis nothing better than exploring your own country with an experience like neverbefore. Our team works hard all the time in order to make your trip amazing andthe fun never ending. Our country Nepal is very well known for its diversity,diversity in everything whether you have a love for Hilly areas, you love tovisit spiritual places, or you have that taste of experiencing the rich androyal life, we have that package that is made for you only.</p>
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