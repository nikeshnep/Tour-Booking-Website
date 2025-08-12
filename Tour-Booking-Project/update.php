<?php
include('database.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Package</title>
    <link rel="stylesheet" href="signup.css">
</head>
<body>
    <div class="signup">
    <form action="#" method="POST">
    <h2>Update Package</h2>
        <label for="pname">Package Name</label>
        <input type="text" name="pname" value="<?php echo $pname;?>"><br><br>
        <label for="destination">Destination</label>
        <input type="text" name="destination" value="<?php echo $destination;?>"><br><br>
        <label for="price">Price</label>
        <input type="text" name="price" value="<?php echo $price;?>"><br><br>
        <label for="duration">Duration</label>
        <input type="text" name="duration" value="<?php echo $duration;?>"><br><br>
        <button type="submit" name="edit">Update</button>
    </form>
    </div>
</body>
</html>

