<?PHP

session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
$email = $_SESSION['user'];



include('database.php');

$sql = "SELECT id FROM user_detail WHERE email = ?";
$stmt = $conn->prepare($sql);

if ($stmt) {
    $stmt->bind_param("s", $email); // Bind the email parameter
    $stmt->execute();
    
    $stmt->bind_result($id); // Bind the result to the variable $id
    
    if ($stmt->fetch()) {
        // $id now contains the id from the database
        
    } else {
        echo "No user found with the given email.";
    }
    
    $stmt->close();
} else {
    echo "Error: " . $conn->error;
}

$name = $email = $phone = "";

$sql = "SELECT name, email, phone FROM user_detail WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 1) {
    $row = $result->fetch_assoc();
    $name = htmlspecialchars($row['name']);
    $email = htmlspecialchars($row['email']);
    $phone = htmlspecialchars($row['phone']);
} else {
    echo "Data not found for the provided ID.";
    exit();
}

$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User setting</title>
    <link rel="stylesheet" href="signup.css">
</head>
<body>
<h3>Update your Account</h3>
<form action="#" method="post">
    <input type="hidden" id="id" name="id" value="<?php echo htmlspecialchars($id);?>"><br>
        <label for="name">Name</label><br>
        <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($name);?>"><br>
        <label for="email">Email</label><br>
        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email);?>"><br>
        <label for="phone">Phone</label><br>
        <input type="text" id="phone" name="phone" value="<?php echo htmlspecialchars($phone);?>"><br><br>
        <button type="submit"  name="update">Update</button>
    </form>

    <h3>Delete Account</h3>
    <form method="post" action="<?php echo ($_SERVER["PHP_SELF"]); ?>">
        <p>Are you sure you want to delete your account? This action cannot be undone.</p>
        <button type="submit" name="delete">Delete Account</button>
    </form>
</body>
</html>