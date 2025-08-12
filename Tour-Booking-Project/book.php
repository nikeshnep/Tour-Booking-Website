<?php
session_start();
include('database.php');
if(isset($_GET['pid'])){
    $pid=$_GET['pid'];
    $sql="SELECT*FROM packages WHERE pid=$pid";
    $result=mysqli_query($conn,$sql);
    $row=mysqli_fetch_assoc($result);
    $pid = $row['pid'];
    $pname=$row['pname'];
    $destination=$row['destination'];
    $price=$row['price'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Packages Booking</title>
    <link rel="stylesheet" href="signup.css"> 
</head>
<body>
    <div class="signup">
    <form action="<?php echo ($_SERVER["PHP_SELF"]); ?>" method="POST">
        <h2>Book Package</h2>
        <label for="email">Email</label> 
        <input type="text" id="email" name="email" value="<?php echo isset($email) ? $email : ''; ?>"></br></br>
        <label for="pid">Package ID</label>
        <input type="text" id="pid" name="pid" value="<?php echo isset($pid) ? $pid : ''; ?>"><br><br>
        <label for="pname">Package Name</label>
        <input type="text" id="pname" name="pname" value="<?php echo isset($pname) ? $pname : ''; ?>"><br><br>
        <label for="destination">Destination</label>
        <input type="text" id="destination" name="destination" value="<?php echo isset($destination) ? $destination : ''; ?>"><br><br>
        <label for="price">Price</label>
        <input type="price" id="price" name="price" value="<?php echo isset($price) ? $price : ''; ?>"></br></br>
        <label for="booking_date">Booking Date</label>
        <input type="date" id="booking_date" name="booking_date" required></br></br>
        <label for="travel_date">Travelling Date</label>
        <input type="date" id="travel_date" name="travel_date" required></br></br>
        <button type="submit" name="book" >Book Now</button>
    </form>
    </div>
</body>
</html>
