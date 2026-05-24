<?php
session_start();
include 'db.php';

if(!isset($_SESSION['user_id']))
{
    header("Location:login.php");
}

$id=$_SESSION['user_id'];

$user=mysqli_fetch_assoc(
mysqli_query($conn,
"SELECT * FROM users WHERE id='$id'")
);

?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="box">

<h1>Welcome <?php echo $_SESSION['name']; ?></h1>

<h2>
Balance : ₹ <?php echo $user['balance']; ?>
</h2>

<hr>

<a href="deposit.php">
<button>Deposit</button>
</a>

<a href="withdraw.php">
<button>Withdraw</button>
</a>

<a href="transfer.php">
<button>Transfer Money</button>
</a>

<a href="history.php">
<button>Transaction History</button>
</a>

<a href="logout.php">
<button>Logout</button>
</a>

</div>

</body>
</html>