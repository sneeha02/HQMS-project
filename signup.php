<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $dob = $_POST['dob'];

    $isAdminChecked = isset($_POST['role']); 

    if ($isAdminChecked) {
        $query = "INSERT INTO admin(name, phone, email, password) 
            VALUES ('$name', '$phone', '$email', '$password')";
    
    } else {
        $query = "INSERT INTO patient(name, phone, email, password, dob) 
            VALUES ('$name', '$phone', '$email', '$password', '$dob')";
    }
       if (!is_numeric($phone) || strlen($phone) != 10) {
    echo "<script>alert('Please enter a valid 10-digit phone number.');</script>";
}
     if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "<script>alert('Please enter a valid email address.');</script>";
}
     if (!ctype_alpha(str_replace(' ', '', $name))) {
    echo "<script>alert('Name must contain only letters and spaces.');</script>";
}


    if ($password != $confirm_password) {
        echo "<script type='text/javascript'> alert('Passwords do not match')</script>";
    } elseif (!empty($email) && !empty($password) && !is_numeric($email)) {
    if (mysqli_query($conn, $query)) {
     echo "<script type='text/javascript'> alert('Successfully registered')</script>";
 } else {
        echo "<script type='text/javascript'> alert('Database error: " . mysqli_error($conn) . "')</script>";
        }
    } else {
        echo "<script type='text/javascript'> alert('Please enter some valid information')</script>";  
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>  
    <link rel="stylesheet" href="signup.css">
</head>
<body>


<form name="form2" method=POST action="">
Name:   <input type="text" name="name" required >
phone:<input type="tel" name="phone"/>
Email:<input type="email" name="email" required="required"/>
password:<input type="password" name="password">
Confirm password:<input type="password" name="confirm_password">
Date of birth:<input type="date" name="dob"/>

<label class="switch">
  <span>Admin Mode</span>
  <input type="checkbox" id="roleToggle" name="role">  
  <span class="slider round"></span>
</label>
<input type="submit" value="submit" name="submit" onclick="func2();">

<p>Already have account?<a href="login.php">SIGN IN</a>
</p>
</form>;

</body>
</html>