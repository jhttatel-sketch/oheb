<?php
session_start();
include "db.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT * FROM applications WHERE user_id='$user_id'";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>Application Status</title>

<style>

body{
    font-family:Arial;
    background:#f4f6f9;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

.container{
    background:white;
    padding:30px;
    width:500px;
    border-radius:10px;
    box-shadow:0 10px 30px rgba(0,0,0,0.1);
}

h2{
    text-align:center;
    margin-bottom:20px;
}

table{
    width:100%;
    border-collapse:collapse;
}

th,td{
    padding:10px;
    border-bottom:1px solid #ddd;
    text-align:left;
}

th{
    background:#003366;
    color:white;
}

.back{
    display:block;
    text-align:center;
    margin-top:20px;
    text-decoration:none;
    color:#003366;
    font-weight:bold;
}

.status{
    font-weight:bold;
}

</style>

</head>

<body>

<div class="container">

<h2>Your Application Status</h2>

<?php
if($result->num_rows > 0){
?>

<table>

<tr>
<th>Course</th>
<th>Year Level</th>
<th>GPA</th>
<th>Status</th>
</tr>

<?php
while($row = $result->fetch_assoc()){
?>

<tr>
<td><?php echo $row['course']; ?></td>
<td><?php echo $row['year_level']; ?></td>
<td><?php echo $row['gpa']; ?></td>
<td class="status"><?php echo $row['status']; ?></td>
</tr>

<?php
}
?>

</table>

<?php
}else{
echo "<p style='text-align:center;'>No application submitted yet.</p>";
}
?>

<a href="dashboard.php" class="back">← Back to Dashboard</a>

</div>

</body>
</html>