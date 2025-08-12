<?php
$err = [];
$name = $email = $phone = $password = '';
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    if(isset($_POST['name']) && !empty($_POST['name']) && trim($_POST['name'])){
        $name = trim($_POST['name']);
        if(!preg_match("/^([A-Z][a-z\s]+)+$/",$name)){
            $err['name'] = 'Enter valid name';
        }
    }
    else{
        $err['name'] = 'Enter full name';
    }
if(isset($_POST['email']) && !empty($_POST['email']) && trim($_POST['email'])){
    $email = trim($_POST['email']);
    if(!preg_match("/^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,4}$/",$email)){
        $err['email'] = "Enter valid email";
    }
}
else{
    $err['email'] = 'Enter your email';
}
if (isset($_POST['phone']) && !empty($_POST['phone']) && trim($_POST['phone'])) {
        $phone = trim($_POST['phone']);
        if (!preg_match("/^[a-z0-9_-]{7,15}$/", $phone)) {
            $err['phone'] = 'Enter valid phone number';
        }

    } else {
        $err['phone'] = 'Enter phone number';
    }
if(isset($_POST['password']) && !empty($_POST['password']) && trim($_POST['password'])){
    $password = trim($_POST['password']);
    if(!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/",$password)){
        $err['password'] = 'Enter valid password';
    }
}
else{
    $err['password'] = 'Enter password';
}

include('database.php');

}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signup</title>
    <link rel="stylesheet" href="signup.css">
</head>
<body>
    <div class="signup">
<form method="POST">
        <h2>Sign Up</h2>
        <label for="name">Name</label>
                <input type="text" name="name" value="<?php echo $name ?>">
                <?php echo isset($err['name'])? $err['name']:''; ?></br></br>
                <label for="email">Email</label>
                <input type="email" name="email" value="<?php echo $email ?>">
                <?php echo isset($err['email'])? $err['email']:''; ?></br></br>
                <label for="phone">Phone Number</label>
                <input type="number" name="phone" value="<?php echo $phone ?>">
                <?php echo isset($err['phone'])? $err['phone']:''; ?></br></br>
                <label for="password">Password</label>
                <input type="password" name="password" value="<?php echo $password ?>">
                <?php echo isset($err['password'])? $err['password']:''; ?></br></br>
            <button type="submit" name="signup">Sign Up</button>
            <p>Already have an account? <a href="login.php">Login here</a></p>
        </form>
    </div>
</body>
</html>