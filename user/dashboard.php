<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['user'])){
    header("Location: login.php");
}

$result = $conn->query("SELECT * FROM jobs");
?>

<h2>Job Listings</h2>
<a href="logout.php">Logout</a>

<?php while($row = $result->fetch_assoc()){ ?>
<div style="border:1px solid black; margin:10px; padding:10px;">
<h3><?= $row['title'] ?></h3>
<p><?= $row['description'] ?></p>
<p><b>Skills:</b> <?= $row['skills'] ?></p>
<p><b>Salary:</b> <?= $row['salary'] ?></p>

<form action="apply.php" method="POST" enctype="multipart/form-data">
<input type="hidden" name="job_id" value="<?= $row['id'] ?>">
<input type="file" name="resume" required>
<button name="apply">Apply</button>
</form>
</div>
<?php } ?>