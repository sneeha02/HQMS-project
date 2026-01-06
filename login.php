<?php
include("db.php");
session_start(); 

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $isAdminChecked = isset($_POST['role']);
    if ($isAdminChecked) {
        $query = "SELECT * FROM admin WHERE email='$email' LIMIT 1";
    } else {
        $query = "SELECT * FROM patient WHERE email='$email' LIMIT 1";
    }

    if (!empty($email) && !empty($password) && !is_numeric($email)) {
        $result = mysqli_query($conn, $query);

        if ($result && mysqli_num_rows($result) > 0) {
            $user_data = mysqli_fetch_assoc($result);

            if ($user_data['password'] == $password) {
    
                if($isAdminChecked) {
                    $_SESSION['user_id'] = $user_data['admin_id']; 
                    header("Location: admindashboard.html");
                    exit();
                }
                $_SESSION['user_id'] = $user_data['patient_id']; 
                header("Location: dashboard.html");
                exit();
            }
        }
        echo "<script type='text/javascript'> alert('Wrong username or password')</script>";
    } else {
        echo "<script type='text/javascript'> alert('Wrong username or password')</script>";
    }
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <link rel="stylesheet" href="./login.css">
</head>
<body>
    <div class="container">
    

        <form method="POST">
        <h2>Login</h2>
        <input type="text" id="username" name="email" placeholder="Username" required>
        <input type="password" id="password" name="password" placeholder="Password" required>
        <label class="switch">
        <span>Admin Mode</span>
        <input type="checkbox" id="roleToggle" name="role">  
         <span class="slider round"></span>
        </label>
        <button type="submit">Login</button>

        <p> Not have an account? <a href="signup.php">Sign up</a> </p>
        <p id="message"></p>
    </form>
    </div>

    
</body>
</html>
