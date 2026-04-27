<?php
session_start();
include("../config/db.php");

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $res = $conn->query("SELECT * FROM users WHERE email='$email'");
    $user = $res->fetch_assoc();

    if($user && password_verify($password, $user['password'])){
        $_SESSION['user'] = $user;

        if($user['role'] == 'student'){
            header("Location: dashboard.php");
        } else {
            header("Location: ../employer/post_job.php");
        }
    } else {
        echo "Invalid login";
    }
}
?>

<h2>Login</h2>
<form method="POST">
<input name="email" type="email" placeholder="Email">
<input name="password" type="password" placeholder="Password">
<button name="login">Login</button>
</form>