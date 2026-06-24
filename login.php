<?php

session_start();
include 'db.php';

if(isset($_POST['login']))
{
    $member_id = $_POST['text'];
    $password = md5($_POST['password']);

    $query = mysqli_query(
        $conn,
        "SELECT * FROM users
         WHERE user_id='$member_id'
         AND password='$password'"
    );

    if(mysqli_num_rows($query) > 0)
    {
        $user = mysqli_fetch_assoc($query);

        $_SESSION['user_id'] = $user['id'];

        header("Location: dashboard.php");
        exit;
    }
    else
    {
        $error = "Invalid Member ID or Password";
    }
}
?>

<!DOCTYPE html>

<html>
<head>

<title>Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container">

<div class="row justify-content-center mt-5">

<div class="col-md-4">

<div class="card shadow">

<div class="card-body">

<h3 class="text-center mb-4">
Vista Value Trips Login
</h3>

<?php if(isset($error)){ ?>

<div class="alert alert-danger">
<?php echo $error; ?>
</div>

<?php } ?>

<form method="POST">

<div class="mb-3">

<label>Sponsor Member ID</label>

<input
type="text"
name="text"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Password</label>

<input
type="password"
name="password"
class="form-control"
required>

</div>

<button
type="submit"
name="login"
class="btn btn-primary w-100">

Login

</button>

</form>

<br>

<a href="register.php"
class="btn btn-success w-100">

New Registration

</a>

</div>

</div>

</div>

</div>

</div>

</body>
</html>
