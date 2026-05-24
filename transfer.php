<?php
session_start();
include 'db.php';

$sender=$_SESSION['user_id'];

$users=mysqli_query($conn,
"SELECT id,name FROM users");

if(isset($_POST['transfer']))
{
    $receiver=$_POST['receiver'];
    $amount=$_POST['amount'];

    $user=mysqli_fetch_assoc(
    mysqli_query($conn,
    "SELECT * FROM users WHERE id='$sender'")
    );

    if($amount <= $user['balance'])
    {
        mysqli_query($conn,
        "UPDATE users
         SET balance=balance-$amount
         WHERE id='$sender'");

        mysqli_query($conn,
        "UPDATE users
         SET balance=balance+$amount
         WHERE id='$receiver'");

        mysqli_query($conn,
        "INSERT INTO transactions(sender_id,receiver_id,type,amount)
         VALUES('$sender','$receiver','Transfer','$amount')");

        echo "Transfer Successful";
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
<title>Transfer</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="box">

<h2>Transfer Money</h2>

<h3>Users List</h3>

<?php
while($u=mysqli_fetch_assoc($users))
{
    echo "ID : ".$u['id']." | ".$u['name']."<br>";
}
?>

<br>

<form method="POST">

<input type="number"
name="receiver"
placeholder="Receiver User ID" required>

<input type="number"
name="amount"
placeholder="Enter Amount" required>

<button name="transfer">
Transfer
</button>

</form>

<br>

<a href="dashboard.php">
Back
</a>

</div>

</body>
</html>