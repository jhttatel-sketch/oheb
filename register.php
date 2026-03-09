<?php
include "db.php";

if(isset($_POST['register'])){
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (fullname,email,password)
            VALUES ('$fullname','$email','$password')";

    if($conn->query($sql)){
        $success = "Registration successful! You can now login.";
    } else {
        $error = "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>CATSU Scholarship Register</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:'Segoe UI',Arial,sans-serif;
    background:linear-gradient(135deg,#003366 0%,#004080 50%,#0066cc 100%);
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    padding:20px;
}

.container{
    background:white;
    padding:50px 40px;
    width:400px;
    border-radius:16px;
    box-shadow:0 20px 60px rgba(0,0,0,0.3);
    text-align:center;
}

.logo{
    font-size:32px;
    font-weight:800;
    color:#003366;
    margin-bottom:8px;
    letter-spacing:2px;
}

.logo-sub{
    font-size:11px;
    color:#666;
    text-transform:uppercase;
    letter-spacing:3px;
    margin-bottom:30px;
}

h2{
    color:#003366;
    margin-bottom:25px;
    font-size:22px;
    font-weight:600;
}

.input-group{
    position:relative;
    margin-bottom:15px;
}

input{
    width:100%;
    padding:14px 16px;
    border:2px solid #e0e0e0;
    border-radius:10px;
    font-size:14px;
    transition:all 0.3s;
}

input:focus{
    outline:none;
    border-color:#003366;
}

button{
    width:100%;
    padding:14px;
    border:none;
    background:linear-gradient(135deg,#003366,#004080);
    color:white;
    font-size:15px;
    font-weight:600;
    border-radius:10px;
    cursor:pointer;
    margin-top:10px;
    transition:transform 0.2s,box-shadow 0.2s;
}

button:hover{
    transform:translateY(-2px);
    box-shadow:0 8px 20px rgba(0,51,102,0.3);
}

.divider{
    height:1px;
    background:#e0e0e0;
    margin:25px 0;
    position:relative;
}

.divider::before{
    content:'or';
    position:absolute;
    left:50%;
    top:50%;
    transform:translate(-50%,-50%);
    background:white;
    padding:0 15px;
    color:#999;
    font-size:12px;
}

p{
    color:#666;
    font-size:14px;
}

a{
    color:#003366;
    text-decoration:none;
    font-weight:600;
}

a:hover{
    text-decoration:underline;
}

.error{
    background:#fee;
    color:#c33;
    padding:12px;
    border-radius:8px;
    margin-bottom:15px;
    font-size:13px;
    border-left:4px solid #c33;
}

.success{
    background:#efe;
    color:#2a2;
    padding:15px;
    border-radius:8px;
    margin-bottom:15px;
    font-size:14px;
    border-left:4px solid #2a2;
}

.success a{
    color:#003366;
    font-weight:600;
    display:inline-block;
    margin-top:8px;
}

</style>

</head>

<body>

<div class="container">

<div class="logo">CATSU</div>
<div class="logo-sub">Scholarship Portal</div>

<h2>Create Account</h2>

<?php
if(isset($error)){
    echo "<div class='error'>$error</div>";
}

if(isset($success)){
    echo "<div class='success'>$success <br><a href='login.php'>Login Here →</a></div>";
}
?>

<form method="POST">

<div class="input-group">
<input type="text" name="fullname" placeholder="Full Name" required>
</div>

<div class="input-group">
<input type="email" name="email" placeholder="Email Address" required>
</div>

<div class="input-group">
<input type="password" name="password" placeholder="Password" required>
</div>

<button type="submit" name="register">Create Account</button>

</form>

<div class="divider"></div>

<p>Already have an account? <a href="login.php">Sign In</a></p>

</div>

</body>
</html>