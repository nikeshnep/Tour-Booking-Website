<?php
    include('database.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Package</title>
    <link rel="stylesheet" href="signup.css">
</head>
<body>
    <div class="signup">
    <form action="#" method="POST" enctype="multipart/form-data">
    <h2>Add New Package</h2>
        <label for="pname">Name</label>
        <input type="text" id="pname" name="pname"><br><br>
        <label for="destination">Destination</label>
        <input type="destination" name="destination"><br><br>
        <label for="price">Price</label>
        <input type="text" id="price" name="price"><br><br>
        <label for="duration">Duration</label>
        <input type="text" id="duration" name="duration"><br><br>
        <label for="image">Image</label>
        <input type="file" name="image" id="image" required><br><br>
        <button type="submit" name="add">Create</button>
    </form>
</div>
</body>
</html>
