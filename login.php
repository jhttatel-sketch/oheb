<?php
session_start();
include "db.php";

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = $conn->query($sql);

    if($result->num_rows > 0){
        $user = $result->fetch_assoc();

        if(password_verify($password, $user['password'])){
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['fullname'] = $user['fullname'];

            header("Location: dashboard.php");
        } else {
            $error = "Invalid password";
        }
    } else {
        $error = "User not found";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>CATSU Scholarship Login</title>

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
    width:380px;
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

</style>

</head>

<body>

<div class="container">

<div class="logo">CATSU</div>
<div class="logo-sub">Scholarship Portal</div>

<h2>Welcome Back</h2>

<?php
if(isset($error)){
    echo "<div class='error'>$error</div>";
}
?>

<form method="POST">

<div class="input-group">
<input type="email" name="email" placeholder="Email Address" required>
</div>

<div class="input-group">
<input type="password" name="password" placeholder="Password" required>
</div>

<button type="submit" name="login">Sign In</button>

</form>

<div class="divider"></div>

<p>No account? <a href="register.php">Register here</a></p>

</div>

</body>
</html>