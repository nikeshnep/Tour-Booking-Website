<?php
include('database.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update</title>
    <link rel="stylesheet" href="signup.css">
</head>
<body>
    <div class="signup">
    <form action="#" method="POST">
    <h2>Update User Details</h2>
        <label for="name">Name</label>
        <input type="text" name="name" value="<?php echo $name;?>"><br><br>
        <label for="email">email</label>
        <input type="email" name="email" value="<?php echo $email;?>"><br><br>
        <button type="submit" name="editu">Update</button>
    </form>
    </div>
</body>
</html>

