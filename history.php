<?php
session_start();
include 'db.php';

$id=$_SESSION['user_id'];

$result=mysqli_query($conn,
"SELECT * FROM transactions
 WHERE sender_id='$id'
 OR receiver_id='$id'
 ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>History</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="box">

<h2>Transaction History</h2>

<table border="1" width="100%">

<tr>
<th>ID</th>
<th>Type</th>
<th>Amount</th>
<th>Date</th>
</tr>

<?php
while($row=mysqli_fetch_assoc($result))
{
?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['type']; ?></td>

<td>₹ <?php echo $row['amount']; ?></td>

<td><?php echo $row['created_at']; ?></td>

</tr>

<?php
}
?>

</table>

<br>

<a href="dashboard.php">
Back
</a>

</div>

</body>
</html>