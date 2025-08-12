<?php
session_start();

$err = [];
$email = $password = '';
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    if(isset($_POST['email']) && !empty($_POST['email']) && trim($_POST['email'])){
        $email = trim($_POST['email']);
        if(!preg_match("/^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,4}$/",$email)){
            $err['email'] = "Enter valid email";
        }
    }
    else{
        $err['email'] = 'Enter your email';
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
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login page</title>
    <link rel="stylesheet" href="signup.css">
</head>
<body>
    <div class="signup">
<form action="<?php echo $_SERVER['PHP_SELF']?>" method="POST">
        <h2>Login</h2>
        <?php
        include('database.php');
        ?>
        <label for="email">Email</label>
                <input type="email" name="email" value="<?php echo $email ?>">
                <?php echo isset($err['email'])? $err['email']:''; ?></br></br>
                <label for="password">Password</label>
                <input type="password" name="password" value="<?php echo $password ?>">
                <?php echo isset($err['password'])? $err['password']:''; ?></br></br>
            <button type="submit" name="login">Login</button>
            <p>Not have an account? <a href="signup.php">Signup here</a></p>
        </form>
</div>
    <button onclick="window.location.href='adminlogin.php';" class='logina'>Admin</button>
</body>
</html>