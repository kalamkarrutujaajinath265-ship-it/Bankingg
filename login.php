<?php
session_start();
include 'db.php';

if(isset($_POST['login']))
{
    $email=$_POST['email'];
    $password=$_POST['password'];

    $sql="SELECT * FROM users
          WHERE email='$email'";

    $result=mysqli_query($conn,$sql);

    if(mysqli_num_rows($result)>0)
    {
        $row=mysqli_fetch_assoc($result);

        if(password_verify($password,$row['password']))
        {
            $_SESSION['user_id']=$row['id'];
            $_SESSION['name']=$row['name'];

            header("Location:dashboard.php");
        }
        else
        {
            echo "Wrong Password";
        }
    }
    else
    {
        echo "User Not Found";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="box">

<h2>Login</h2>

<form method="POST">

<input type="email"
name="email"
placeholder="Enter Email" required>

<input type="password"
name="password"
placeholder="Enter Password" required>

<button name="login">
Login
</button>

</form>

<br>

<a href="register.php">
Create New Account
</a>

</div>

</body>
</html>