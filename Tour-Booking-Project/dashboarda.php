<?PHP
session_start();
if(!isset($_SESSION['username'])){
    header("location: adminlogin.php");
} 
include('database.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    <link rel="stylesheet" href="dashboarda.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <div class="sidebar">
          <img src="logo.png" class="logo"/>
            <ul class="sidebar-menu">
                <li><a href="packagesa.php">Manage Packages</a></li>
                <li><a href="bookingsa.php">Manage Bookings</a></li>
                <li><a href="manage.php">Manage User</a></li>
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
            <h2>Total Users</h2>
            <p><?php echo $total_users; ?></p>
        </div>
        <div class="card">
            <h2>Available Packages</h2>
            <p><?php echo $total_packages; ?></p>
        </div>
    </div>
    
</body>
</html>
