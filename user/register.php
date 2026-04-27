<?php
include("../config/db.php");

if(isset($_POST['register'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    $conn->query("INSERT INTO users (name,email,password,role)
                  VALUES ('$name','$email','$password','$role')");
}
?>

<h2>Register</h2>
<form method="POST">
<input name="name" placeholder="Name" required>
<input name="email" type="email" placeholder="Email" required>
<input name="password" type="password" placeholder="Password" required>

<select name="role">
<option value="student">Student</option>
<option value="employer">Employer</option>
</select>

<button name="register">Register</button>
</form>