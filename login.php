<?php

session_start();

include 'config/database.php';

if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = mysqli_query(
        $conn,
        "SELECT * FROM users
        WHERE username='$username'"
    );

    $user = mysqli_fetch_assoc($query);

if($user){

    if(md5($password) == $user['password']){

        $_SESSION['login']=true;

        $_SESSION['nama']=$user['nama'];

        $_SESSION['role']=$user['role'];

        header("Location: admin/dashboard.php");

        exit;
    }
}

    $error = "Login gagal";
}
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="assets/css/login.css">
<title>Login Admin</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-4">

<div class="card shadow">

<div class="card-header">

<h4>Login Admin</h4>

</div>

<div class="card-body">

<?php if(isset($error)): ?>

<div class="alert alert-danger">

<?= $error ?>

</div>

<?php endif ?>

<form method="post">

<input
type="text"
name="username"
class="form-control mb-3"
placeholder="Username">

<input
type="password"
name="password"
class="form-control mb-3"
placeholder="Password">

<button
name="login"
class="btn btn-primary w-100">

Login

</button>

</form>

</div>

</div>

</div>

</div>

</div>

</body>
</html>