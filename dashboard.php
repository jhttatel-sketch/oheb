<?php
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>CATSU Scholarship Dashboard</title>

<style>

body{
    font-family:Arial;
    background:#f5f7fa;
}

.navbar{
    background:#003366;
    color:white;
    padding:15px 40px;
    display:flex;
    justify-content:space-between;
}

.container{
    padding:40px;
}

.card{
    background:white;
    padding:25px;
    border-radius:10px;
    margin-bottom:25px;
}

.features{
    display:flex;
    gap:20px;
}

.box{
    background:white;
    padding:25px;
    border-radius:10px;
    width:250px;
    text-align:center;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

.box-icon{
    font-size:30px;
    margin-bottom:10px;
}

.btn{
    display:inline-block;
    margin-top:10px;
    padding:10px 15px;
    background:#003366;
    color:white;
    text-decoration:none;
    border-radius:6px;
}

</style>

</head>

<body>

<div class="navbar">
<h2>CATSU Scholarship Portal</h2>
<a href="logout.php" style="color:white;">Logout</a>
</div>

<div class="container">

<div class="card">
<h2>Welcome, <?php echo $_SESSION['fullname']; ?> 👋</h2>
<p>Manage your scholarship application below.</p>
</div>

<div class="features">

<div class="box">
<div class="box-icon">📝</div>
<h3>Apply Scholarship</h3>
<p>Submit your scholarship application.</p>
<a href="apply.php" class="btn">Apply Now</a>
</div>

<div class="box">
<div class="box-icon">📊</div>
<h3>Application Status</h3>
<p>Check your scholarship status.</p>
<a href="status.php" class="btn">View Status</a>
</div>

</div>

</div>

</body>
</html>