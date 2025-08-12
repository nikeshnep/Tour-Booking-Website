<?php
$servername = "localhost"; 
$username = "root";
$password = "";
$database = "prj_db";
$conn = new mysqli($servername, $username, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
function hashpassword($password){
    return password_hash($password, PASSWORD_DEFAULT);
}
if(isset($_POST['signup'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $password = hashPassword($_POST['password']);
    if(empty($name) || empty($email) || empty($phone) || empty($password)) {
        echo "All fields are required";
    } else { 
    $sql = "INSERT INTO user_detail (name, email, phone, password) VALUES ('$name', '$email', '$phone', '$password')";
    if ($conn->query($sql) === TRUE) {
        header("Location: login.php");
            exit();
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
}
if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password']; 
    $sql = "SELECT email, password FROM user_detail WHERE email='$email'";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $stored_password = $row["password"];
        if (password_verify($password, $stored_password)) {
            $_SESSION['user'] = $email;
    header("location: dashboard.php");
        } else {
            echo "Incorrect password";
        }
    } else {
        echo "Sign up first!";
    }
}
if(isset($_POST['adminlogin'])){
    $username = $_POST['username'];
    $password = $_POST['password']; 
    $sql = "SELECT username, password FROM admin WHERE username='$username'";
    $result = $conn->query($sql);
    if ($result && $result->num_rows > 0) {
        $_SESSION['username'] = $username;
        header("Location: dashboarda.php");
        exit();
    } else {
        echo "Incorrect email or password ";
    }
}

if (isset($_POST['add'])) {
    $pname = $_POST['pname'];
    $destination = $_POST['destination'];
    $price = $_POST['price'];
    $duration = $_POST['duration'];
    $target_dir = "uploads/";
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0755, true);
    }else {
        chmod($target_dir, 0755);
    }
    $unique_filename = uniqid() . "_" . basename($_FILES["image"]["name"]);
    $target_file = $target_dir . $unique_filename;
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
    $check = getimagesize($_FILES["image"]["tmp_name"]);
    if ($check !== false) {
        if ($_FILES["image"]["size"] > 5000000) {
            echo "Sorry, your file is too large.";
            exit;
        }
        if ($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif") {
            echo "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
            exit;
        }
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                       $stmt = $conn->prepare("INSERT INTO packages (pname, destination, price, duration, img_path) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("ssiss", $pname, $destination, $price, $duration, $target_file);
            if ($stmt->execute()) {
                header("location: packagesa.php");
            } else {
                echo "Error: " . $stmt->error;
            }
            $stmt->close();
        } else {
            echo "Sorry, there was an error uploading your file.";
        }
    } else {
        echo "File is not an image.";
    }
}

if(isset($_GET['did'])){
    $pid=$_GET['did'];
    $sql = "DELETE FROM packages WHERE pid=$pid";
    if ($conn->query($sql) === TRUE) {
        header("Location: packagesa.php");
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
if(isset($_GET['uid'])){
$pid=$_GET['uid'];
$sql="SELECT*FROM packages WHERE pid=$pid";
$result=mysqli_query($conn,$sql);
$row=mysqli_fetch_assoc($result);
$pname=$row['pname'];
$destination=$row['destination'];
$price=$row['price'];
$duration=$row['duration'];
if(isset($_POST['edit'])){
    $pname = $_POST['pname'];
    $destination = $_POST['destination'];
    $price = $_POST['price'];
    $duration = $_POST['duration'];
    $sql = "UPDATE packages SET pid='$pid', pname='$pname', destination='$destination', price='$price', duration='$duration' WHERE pid=$pid";
    if ($conn->query($sql) === TRUE) {
        header("Location: packagesa.php");
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
}

if(isset($_POST['book'])){
    $email = $_POST['email'];
    $pid = $_POST['pid'];
    $pname = $_POST['pname'];
    $destination = $_POST['destination'];
    $price = $_POST['price'];
    $booking_date = $_POST['booking_date'];
    $travel_date = $_POST['travel_date'];
    $pid = $_POST['pid'];
    $sql = "INSERT INTO bookings (email, pname, destination, price, booking_date, travel_date, pid ) VALUES ('$email', '$pname', '$destination', '$price', '$booking_date', '$travel_date', '$pid')";
    if ($conn->query($sql) === TRUE) {
        header("Location: packagesu.php");
            exit();
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}


if (isset($_POST['update'])) {
    $id = trim($_POST['id']);
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    
    print_r($_POST);
    if (isset($_POST['id'])) {
        $id = $_POST['id'];
        $stmt = $conn->prepare("UPDATE user_detail SET name=?, email=?, phone=? WHERE id=?");
        $stmt->bind_param("sssi", $name, $email, $phone, $id);

        if ($stmt->execute()) {
            header("Location: dashboard.php");
            exit();
        } else {
            echo "Error: " . $stmt->error;
        }

        $stmt->close();
    } else {
        echo "Error: User ID is not set.";
    }
}


    if (isset($_POST['delete'])) {
        $sql = "DELETE FROM user_detail WHERE email = ?";
         $stmt = $conn->prepare($sql);
     $stmt->bind_param("s", $email);
        if ($stmt->execute()) {
                session_destroy();
         header("Location: login.php");
         exit();
     } else {
               echo "Error: " . $stmt->error;
     }
        $stmt->close();
 }
 
 function getTotalCount($conn, $table) {
    $query = "SELECT COUNT(*) AS total_count FROM $table";
    $result = $conn->query($query);
    $row = $result->fetch_assoc();
    return $row['total_count'];
}
$total_bookings = getTotalCount($conn, "bookings");
$total_users = getTotalCount($conn, "user_detail");
$total_packages = getTotalCount($conn, "packages");


if(isset($_GET['caid'])){
    $bid=$_GET['caid'];
    $sql = "UPDATE bookings SET status='cancelled' WHERE bid=$bid";
    if ($conn->query($sql) === TRUE) {
        header("Location: bookingsa.php");
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
if(isset($_GET['cid'])){
    $bid=$_GET['cid'];
    $sql = "UPDATE bookings SET status='confirmed' WHERE bid=$bid";
    if ($conn->query($sql) === TRUE) {
        header("Location: bookingsa.php");
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
if(isset($_GET['cauid'])){
    $bid=$_GET['cauid'];
    $sql = "UPDATE bookings SET status='cancelled' WHERE bid=$bid";
    if ($conn->query($sql) === TRUE) {
        header("Location: bookingsu.php");
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
if(isset($_GET['gid'])){
    $id=$_GET['gid'];
    $sql = "DELETE FROM user_detail WHERE id=$id";
    if ($conn->query($sql) === TRUE) {
        header("Location: manage.php");
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
if(isset($_GET['hid'])){
$id=$_GET['hid'];
$sql="SELECT*FROM user_detail WHERE id=$id";
$result=mysqli_query($conn,$sql);
$row=mysqli_fetch_assoc($result);
$name=$row['name'];
$email=$row['email'];
if(isset($_POST['editu'])){
    $name = $_POST['name'];
    $email=$_POST['email'];
    $sql = "UPDATE user_detail SET id='$id', name='$name', email='$email' WHERE id=$id";
    if ($conn->query($sql) === TRUE) {
        header("Location: manage.php");
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
}

