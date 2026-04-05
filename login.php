<?php
session_start();
include "db.php";

if(isset($_POST['login'])){
    $email    = $_POST['email'];
    $password = $_POST['password'];

    $sql    = "SELECT * FROM users WHERE email='$email'";
    $result = $conn->query($sql);

    if($result->num_rows > 0){
        $user = $result->fetch_assoc();

        if(password_verify($password, $user['password'])){
            $_SESSION['user_id']  = $user['id'];
            $_SESSION['fullname'] = $user['fullname'];
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Incorrect password. Please try again.";
        }
    } else {
        $error = "No account found with that email.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sign In — CATSU Scholarship Portal</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
<style>

*, *::before, *::after {
    box-sizing: border-box;
    margin: 0; padding: 0;
}

:root {
    --navy:    #0a1628;
    --navy2:   #112240;
    --gold:    #c9973a;
    --gold-lt: #e8b95a;
    --cream:   #f7f3ed;
    --muted:   #8a9ab5;
    --border:  rgba(201,151,58,0.25);
    --radius:  10px;
}

body {
    font-family: 'DM Sans', sans-serif;
    background: var(--navy);
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 40px 20px;
    position: relative;
    overflow: hidden;
}

body::before {
    content: '';
    position: fixed; inset: 0;
    background:
        radial-gradient(ellipse 60% 50% at 15% 25%, rgba(201,151,58,0.07) 0%, transparent 60%),
        radial-gradient(ellipse 50% 40% at 85% 75%, rgba(17,34,64,0.8) 0%, transparent 60%);
    pointer-events: none;
}

.ring {
    position: fixed;
    border-radius: 50%;
    border: 1px solid rgba(201,151,58,0.08);
    pointer-events: none;
}
.ring-1 { width: 480px; height: 480px; top: -140px; right: -140px; }
.ring-2 { width: 260px; height: 260px; bottom: -60px; left: -60px; border-color: rgba(201,151,58,0.05); }

/* ── Admin pill ── */
.admin-btn {
    position: fixed;
    top: 20px; left: 20px;
    z-index: 10;
    display: inline-flex;
    align-items: center;
    gap: 7px;
    background: rgba(17,34,64,0.9);
    border: 1px solid var(--border);
    color: var(--muted);
    font-family: 'DM Sans', sans-serif;
    font-size: 12px;
    font-weight: 500;
    letter-spacing: 0.5px;
    padding: 8px 16px;
    border-radius: 50px;
    text-decoration: none;
    backdrop-filter: blur(8px);
    transition: color 0.2s, border-color 0.2s, background 0.2s;
}
.admin-btn svg { transition: transform 0.2s; }
.admin-btn:hover {
    color: var(--gold-lt);
    border-color: rgba(201,151,58,0.5);
    background: rgba(201,151,58,0.08);
}
.admin-btn:hover svg { transform: translateX(-2px); }

/* ── Card ── */
.card {
    position: relative;
    z-index: 1;
    background: var(--navy2);
    border: 1px solid var(--border);
    border-radius: 18px;
    width: 100%;
    max-width: 420px;
    padding: 44px 40px;
    box-shadow: 0 30px 80px rgba(0,0,0,0.5), 0 0 0 1px rgba(255,255,255,0.03) inset;
    animation: fadeUp 0.5s ease both;
}

@keyframes fadeUp {
    from { opacity:0; transform:translateY(20px); }
    to   { opacity:1; transform:translateY(0); }
}

/* ── Brand ── */
.brand {
    text-align: center;
    margin-bottom: 30px;
}

.logo-mark {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 52px; height: 52px;
    border-radius: 14px;
    background: linear-gradient(135deg, var(--gold) 0%, #9b6e1f 100%);
    margin-bottom: 14px;
    box-shadow: 0 6px 24px rgba(201,151,58,0.35);
}
.logo-mark svg { width: 26px; height: 26px; }

.logo-wordmark {
    font-family: 'Playfair Display', serif;
    font-size: 22px;
    color: var(--cream);
    letter-spacing: 3px;
    display: block;
    line-height: 1;
    margin-bottom: 5px;
}

.logo-sub {
    font-size: 10px;
    font-weight: 500;
    letter-spacing: 2.5px;
    text-transform: uppercase;
    color: var(--muted);
}

/* ── Heading ── */
.heading {
    text-align: center;
    margin-bottom: 28px;
}

.heading h1 {
    font-family: 'Playfair Display', serif;
    font-size: 24px;
    color: var(--cream);
    margin-bottom: 6px;
}

.heading h1 span { color: var(--gold); }

.heading p {
    font-size: 13px;
    color: var(--muted);
    font-weight: 300;
}

/* ── Divider ── */
.divider {
    height: 1px;
    background: linear-gradient(90deg, transparent, var(--border), transparent);
    margin: 24px 0;
}

/* ── Alert ── */
.alert {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    padding: 12px 14px;
    border-radius: var(--radius);
    font-size: 13px;
    margin-bottom: 20px;
    animation: fadeUp 0.3s ease both;
    background: rgba(255,69,58,0.1);
    border: 1px solid rgba(255,69,58,0.25);
    color: #ff7b74;
}

.alert-icon {
    flex-shrink: 0;
    width: 18px; height: 18px;
    border-radius: 50%;
    background: rgba(255,69,58,0.2);
    display: flex; align-items: center; justify-content: center;
    font-size: 11px; font-weight: 700;
    margin-top: 1px;
}

/* ── Fields ── */
.field {
    margin-bottom: 13px;
    position: relative;
}

.field label {
    display: block;
    font-size: 11px;
    font-weight: 500;
    letter-spacing: 0.8px;
    text-transform: uppercase;
    color: var(--muted);
    margin-bottom: 6px;
}

.field-icon {
    position: absolute;
    left: 13px;
    bottom: 12px;
    color: var(--muted);
    pointer-events: none;
    transition: color 0.2s;
}

.field input {
    width: 100%;
    background: rgba(255,255,255,0.04);
    border: 1px solid rgba(255,255,255,0.09);
    color: var(--cream);
    font-family: 'DM Sans', sans-serif;
    font-size: 14px;
    font-weight: 300;
    padding: 11px 14px 11px 38px;
    border-radius: var(--radius);
    outline: none;
    transition: border-color 0.25s, background 0.25s, box-shadow 0.25s;
}

.field input::placeholder { color: rgba(138,154,181,0.45); }

.field input:focus {
    border-color: rgba(201,151,58,0.55);
    background: rgba(201,151,58,0.05);
    box-shadow: 0 0 0 3px rgba(201,151,58,0.08);
}

.field:focus-within .field-icon { color: var(--gold); }

/* Password toggle */
.toggle-pw {
    position: absolute;
    right: 13px; bottom: 11px;
    background: none; border: none; padding: 2px;
    color: var(--muted); cursor: pointer;
    transition: color 0.2s;
    line-height: 0;
}
.toggle-pw:hover { color: var(--gold-lt); }
.field input[name="password"] { padding-right: 40px; }

/* ── Submit ── */
.btn-submit {
    width: 100%;
    padding: 13px;
    background: linear-gradient(135deg, var(--gold) 0%, #b07d22 100%);
    color: var(--navy);
    font-family: 'DM Sans', sans-serif;
    font-size: 14px;
    font-weight: 600;
    letter-spacing: 0.4px;
    border: none;
    border-radius: var(--radius);
    cursor: pointer;
    margin-top: 6px;
    transition: opacity 0.2s, transform 0.2s, box-shadow 0.2s;
    box-shadow: 0 4px 20px rgba(201,151,58,0.28);
}

.btn-submit:hover {
    opacity: 0.91;
    transform: translateY(-1px);
    box-shadow: 0 8px 28px rgba(201,151,58,0.4);
}
.btn-submit:active { transform: translateY(0); }

/* ── Footer ── */
.card-footer {
    text-align: center;
    font-size: 13px;
    color: var(--muted);
    font-weight: 300;
}

.card-footer a {
    color: var(--gold-lt);
    text-decoration: none;
    font-weight: 500;
    transition: color 0.2s;
}
.card-footer a:hover { color: var(--gold); }

@media (max-width: 460px) {
    .card { padding: 34px 24px; }
    .admin-btn span { display: none; }
}

</style>
</head>
<body>

<div class="ring ring-1"></div>
<div class="ring ring-2"></div>

<!-- Admin button -->
<a href="admin.php" class="admin-btn">
    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
    </svg>
    <span>Admin Panel</span>
</a>

<div class="card">

    <div class="brand">
        <div class="logo-mark">
            <svg viewBox="0 0 24 24" fill="none">
                <path d="M12 3L2 8l10 5 10-5-10-5z" fill="#0a1628"/>
                <path d="M6 10.5v4.5c0 1.657 2.686 3 6 3s6-1.343 6-3V10.5" fill="#0a1628" opacity="0.7"/>
                <path d="M2 8v5" stroke="#0a1628" stroke-width="2" stroke-linecap="round"/>
            </svg>
        </div>
        <span class="logo-wordmark">CATSU</span>
        <span class="logo-sub">Scholarship Portal</span>
    </div>

    <div class="heading">
        <h1>Welcome <span>Back</span></h1>
        <p>Sign in to access your scholarship dashboard.</p>
    </div>

    <?php if(isset($error)): ?>
    <div class="alert">
        <div class="alert-icon">!</div>
        <span><?= $error ?></span>
    </div>
    <?php endif; ?>

    <form method="POST" action="" autocomplete="off">

        <div class="field">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" placeholder="you@example.com" required>
            <span class="field-icon">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="2" y="4" width="20" height="16" rx="2"/><path d="M2 7l10 7 10-7"/>
                </svg>
            </span>
        </div>

        <div class="field">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Enter your password" required>
            <span class="field-icon">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V7a4 4 0 018 0v4"/>
                </svg>
            </span>
            <button type="button" class="toggle-pw" onclick="togglePassword()" title="Show/hide password">
                <svg id="eye-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7z"/><circle cx="12" cy="12" r="3"/>
                </svg>
            </button>
        </div>

        <button type="submit" name="login" class="btn-submit">Sign In →</button>

    </form>

    <div class="divider"></div>

    <div class="card-footer">
        Don't have an account? <a href="register.php">Register here</a>
    </div>

</div>

<script>
function togglePassword() {
    const input = document.getElementById('password');
    const icon  = document.getElementById('eye-icon');
    const show  = input.type === 'password';
    input.type  = show ? 'text' : 'password';
    icon.innerHTML = show
        ? '<path d="M17.94 17.94A10.07 10.07 0 0112 20c-7 0-11-8-11-8a18.45 18.45 0 015.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0112 4c7 0 11 8 11 8a18.5 18.5 0 01-2.16 3.19"/><line x1="1" y1="1" x2="23" y2="23"/>'
        : '<path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7z"/><circle cx="12" cy="12" r="3"/>';
}
</script>

</body>
</html>