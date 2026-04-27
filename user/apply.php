<?php
session_start();
include("../config/db.php");

if(isset($_POST['apply'])){
    $job_id = $_POST['job_id'];
    $user_id = $_SESSION['user']['id'];

    $file = $_FILES['resume']['name'];
    $tmp = $_FILES['resume']['tmp_name'];

    move_uploaded_file($tmp, "../uploads/".$file);

    $conn->query("INSERT INTO applications (user_id,job_id,resume)
                  VALUES ('$user_id','$job_id','$file')");

    echo "Applied Successfully";
}
?>