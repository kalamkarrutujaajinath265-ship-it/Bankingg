<?php
session_start();
include 'db.php';

$id=$_SESSION['user_id'];

if(isset($_POST['deposit']))
{
    $amount=$_POST['amount'];

    mysqli_query($conn,
    "UPDATE users
     SET balance=balance+$amount
     WHERE id='$id'");

    mysqli_query($conn,
    "INSERT INTO transactions(sender_id,type,amount)
     VALUES('$id','Deposit','$amount')");

    echo "Money Deposited";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Deposit</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="box">

<h2>Deposit Money</h2>

<form method="POST">

<input type="number"
name="amount"
placeholder="Enter Amount" required>

<button name="deposit">
Deposit
</button>

</form>

<br>

<a href="dashboard.php">
Back
</a>

</div>

</body>
</html>