<?php

session_start();

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit;
}

include 'db.php';

$id = $_SESSION['user_id'];

$query = mysqli_query(
    $conn,
    "SELECT * FROM users WHERE id='$id'"
);

$user = mysqli_fetch_assoc($query);

?>

<!DOCTYPE html>
<html>

<head>

<title>Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-primary">

<div class="container">

<span class="navbar-brand">
Vista Value Trips Dashboard
</span>

<a href="logout.php"
class="btn btn-light">
Logout
</a>

</div>

</nav>

<div class="container mt-4">

<div class="row">

<div class="col-md-3">
<div class="card shadow">
<div class="card-body text-center">
<h5>Total Team</h5>
<h3>12</h3>
</div>
</div>
</div>

<div class="col-md-3">
<div class="card shadow">
<div class="card-body text-center">
<h5>Direct Team</h5>
<h3>4</h3>
</div>
</div>
</div>

<div class="col-md-3">
<div class="card shadow">
<div class="card-body text-center">
<h5>Income</h5>
<h3>₹5000</h3>
</div>
</div>
</div>

<div class="col-md-3">
<div class="card shadow">
<div class="card-body text-center">
<h5>Wallet</h5>
<h3>₹2000</h3>
</div>
</div>
</div>

</div>

<div class="card mt-4 shadow">

<div class="card-body">

<h4>User Profile</h4>

<hr>

<p><strong>User ID:</strong> <?php echo $user['user_id']; ?></p>

<p><strong>Name:</strong>
<?php echo $user['first_name'].' '.$user['last_name']; ?>
</p>

<p><strong>Email:</strong>
<?php echo $user['email']; ?>
</p>

<p><strong>Phone:</strong>
<?php echo $user['phone']; ?>
</p>

<p><strong>Position:</strong>
<?php echo $user['position']; ?>
</p>

</div>

</div>

</div>

</body>
</html>