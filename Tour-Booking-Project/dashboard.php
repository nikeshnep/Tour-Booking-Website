<?PHP
session_start();
if(!isset($_SESSION['user'])){
    header("location: login.php");
} 
include('database.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Panel</title>
    <link rel="stylesheet" href="dashboard.css">   
</head>
<body>
    <div class="sidebar">
          <img src="logo.png" class="logo"/>
            <ul class="sidebar-menu">
                <li><a href="packagesu.php">View Packages</a></li>
                <li><a href="bookingsu.php">View Bookings</a></li>
                <li><a href="setting.php">Settings</a></li>
            </ul>
    </div>
    <div class="header">
        <h1>Tour Package Booking System</h1>
        <a href="logout.php" class="logout-btn">Logout</a>
    </div>
    <div class="card-container">
        <div class="card">
            <h2>Total Bookings</h2>
            <p><?php echo $total_bookings; ?></p>
        </div>
        <div class="card">
            <h2>Available Packages</h2>
            <p><?php echo $total_packages; ?></p>
        </div>
        </div>
        <div class="img-container">
    <img src="pic7.jpg">
    </div>
</body>
</html>
