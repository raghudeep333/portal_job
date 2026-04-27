<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['user'])){
    header("Location: ../user/login.php");
}

if(isset($_POST['post'])){
    $title = $_POST['title'];
    $desc = $_POST['description'];
    $skills = $_POST['skills'];
    $salary = $_POST['salary'];
    $emp_id = $_SESSION['user']['id'];

    $conn->query("INSERT INTO jobs (title,description,skills,salary,employer_id)
                  VALUES ('$title','$desc','$skills','$salary','$emp_id')");
}
?>

<h2>Post Job</h2>
<a href="../user/logout.php">Logout</a>

<form method="POST">
<input name="title" placeholder="Job Title">
<textarea name="description" placeholder="Description"></textarea>
<input name="skills" placeholder="Skills">
<input name="salary" placeholder="Salary">
<button name="post">Post Job</button>
</form>

<a href="view_applicants.php">View Applicants</a>