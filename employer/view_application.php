<?php
include("../config/db.php");

$result = $conn->query("
SELECT users.name, jobs.title, applications.resume, applications.status
FROM applications
JOIN users ON users.id = applications.user_id
JOIN jobs ON jobs.id = applications.job_id
");

while($row = $result->fetch_assoc()){
    echo "<h4>".$row['name']."</h4>";
    echo "Job: ".$row['title']."<br>";
    echo "Resume: ".$row['resume']."<br>";
    echo "Status: ".$row['status']."<hr>";
}
?>