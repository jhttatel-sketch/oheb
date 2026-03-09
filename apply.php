<?php
session_start();
include "db.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

if(isset($_POST['apply'])){

    $user_id = $_SESSION['user_id'];
    $course = $_POST['course'];
    $year_level = $_POST['year_level'];
    $gpa = $_POST['gpa'];

    $sql = "INSERT INTO applications (user_id, course, year_level, gpa)
            VALUES ('$user_id','$course','$year_level','$gpa')";

    if($conn->query($sql)){
        $success = "Application submitted successfully!";
    }else{
        $error = "Error submitting application";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Apply Scholarship</title>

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
    width:350px;
    border-radius:10px;
    box-shadow:0 10px 30px rgba(0,0,0,0.1);
}

h2{
    text-align:center;
    margin-bottom:20px;
}

input{
    width:100%;
    padding:10px;
    margin-bottom:15px;
    border:1px solid #ccc;
    border-radius:6px;
}

button{
    width:100%;
    padding:10px;
    border:none;
    background:#003366;
    color:white;
    border-radius:6px;
    cursor:pointer;
}

button:hover{
    background:#004080;
}

.back{
    display:block;
    text-align:center;
    margin-top:15px;
    text-decoration:none;
    color:#003366;
}

.success{
    background:#e7f9ed;
    padding:10px;
    margin-bottom:10px;
}

.error{
    background:#ffe5e5;
    padding:10px;
    margin-bottom:10px;
}

</style>

</head>

<body>

<div class="container">

<h2>Scholarship Application</h2>

<?php
if(isset($success)) echo "<div class='success'>$success</div>";
if(isset($error)) echo "<div class='error'>$error</div>";
?>

<form method="POST">

<input type="text" name="course" placeholder="Course" required>

<input type="text" name="year_level" placeholder="Year Level" required>

<input type="text" name="gpa" placeholder="GPA" required>

<button type="submit" name="apply">Submit Application</button>

</form>

<a href="dashboard.php" class="back">← Back to Dashboard</a>

</div>

</body>
</html>