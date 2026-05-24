<?php
session_start();
include 'db.php';

$id=$_SESSION['user_id'];

$user=mysqli_fetch_assoc(
mysqli_query($conn,
"SELECT * FROM users WHERE id='$id'")
);

if(isset($_POST['withdraw']))
{
    $amount=$_POST['amount'];

    if($amount <= $user['balance'])
    {
        mysqli_query($conn,
        "UPDATE users
         SET balance=balance-$amount
         WHERE id='$id'");

        mysqli_query($conn,
        "INSERT INTO transactions(sender_id,type,amount)
         VALUES('$id','Withdraw','$amount')");

        echo "Withdrawal Successful";
    }
    else
    {
        echo "Insufficient Balance";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Withdraw</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="box">

<h2>Withdraw Money</h2>

<form method="POST">

<input type="number"
name="amount"
placeholder="Enter Amount" required>

<button name="withdraw">
Withdraw
</button>

</form>

<br>

<a href="dashboard.php">
Back
</a>

</div>

</body>
</html>