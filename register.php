<?php
include 'db.php';

if(isset($_POST['register']))
{
    $name=$_POST['name'];
    $email=$_POST['email'];
    $password=$_POST['password'];

    $pass=password_hash($password,PASSWORD_DEFAULT);

    $sql="INSERT INTO users(name,email,password)
          VALUES('$name','$email','$pass')";

    mysqli_query($conn,$sql);

    echo "Registration Successful";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="box">

<h2>Create Account</h2>

<form method="POST">

<input type="text"
name="name"
placeholder="Enter Name" required>

<input type="email"
name="email"
placeholder="Enter Email" required>

<input type="password"
name="password"
placeholder="Enter Password" required>

<button name="register">
Register
</button>

</form>

<br>

<a href="login.php">
Already have account?
</a>

</div>

</body>
</html>