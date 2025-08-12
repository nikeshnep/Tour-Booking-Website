<?php
session_start();
$err = [];
$username = $password = '';
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    if(isset($_POST['username']) && !empty($_POST['username']) && trim($_POST['username'])){
        $username = trim($_POST['username']);
        if(!preg_match("/^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,4}$/",$username)){
            $err['username'] = "Enter valid email";
        }
    }
    else{
        $err['username'] = 'Enter your email';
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
    <title>Admin Login page</title>
    <link rel="stylesheet" href="signup.css">
</head>
<body>
    <div class="signup">
<form action="<?php echo $_SERVER['PHP_SELF']?>" method="POST">
        <h2>Login</h2>
        <?php
        include('database.php');
        ?>
        <label for="username">Username</label>
                <input type="email" name="username" value="<?php echo $username ?>">
                <?php echo isset($err['username'])? $err['username']:''; ?></br></br>
                <label for="password">Password</label>
                <input type="password" name="password" value="<?php echo $password ?>">
                <?php echo isset($err['password'])? $err['password']:''; ?></br></br>
            <button type="submit" name="adminlogin">Login</button>
        </form>
    </div>
</body>
</html>