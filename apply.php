<?php
session_start();
include "db.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

if(isset($_POST['apply'])){

    $user_id = $_SESSION['user_id'];

    $fullname = htmlspecialchars($_POST['fullname']);
    $course = htmlspecialchars($_POST['course']);
    $year_level = $_POST['year_level'];
    $gpa = $_POST['gpa'];
    $contact = htmlspecialchars($_POST['contact']);
    $address = htmlspecialchars($_POST['address']);
    $family_income = $_POST['family_income'];
    $reason = htmlspecialchars($_POST['reason']);

    if($gpa < 1 || $gpa > 5){
        $error = "GPA must be between 1.0 and 5.0";
    } else {
        $check = $conn->prepare("SELECT id FROM applications WHERE user_id = ?");
        $check->bind_param("i", $user_id);
        $check->execute();
        $result = $check->get_result();

        if($result->num_rows > 0){
            $error = "You have already submitted an application.";
        } else {
            $stmt = $conn->prepare("INSERT INTO applications 
            (user_id, fullname, course, year_level, gpa, contact, address, family_income, reason) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");

            $stmt->bind_param("isssdssds",
                $user_id,
                $fullname,
                $course,
                $year_level,
                $gpa,
                $contact,
                $address,
                $family_income,
                $reason
            );

            if($stmt->execute()){
                $success = "Your application has been submitted successfully!";
            } else {
                $error = "Something went wrong. Please try again.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Scholarship Application</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
<style>

*, *::before, *::after {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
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
    overflow-x: hidden;
}

/* Subtle geometric background */
body::before {
    content: '';
    position: fixed;
    inset: 0;
    background:
        radial-gradient(ellipse 60% 50% at 10% 20%, rgba(201,151,58,0.07) 0%, transparent 60%),
        radial-gradient(ellipse 50% 40% at 90% 80%, rgba(17,34,64,0.8) 0%, transparent 60%);
    pointer-events: none;
    z-index: 0;
}

body::after {
    content: '';
    position: fixed;
    top: -60px; right: -60px;
    width: 320px; height: 320px;
    border-radius: 50%;
    border: 1px solid rgba(201,151,58,0.12);
    pointer-events: none;
    z-index: 0;
}

/* ── Card ── */
.card {
    position: relative;
    z-index: 1;
    background: var(--navy2);
    border: 1px solid var(--border);
    border-radius: 18px;
    width: 100%;
    max-width: 560px;
    padding: 48px 44px;
    box-shadow: 0 30px 80px rgba(0,0,0,0.45), 0 0 0 1px rgba(255,255,255,0.03) inset;
    animation: fadeUp 0.55s ease both;
}

@keyframes fadeUp {
    from { opacity:0; transform: translateY(22px); }
    to   { opacity:1; transform: translateY(0); }
}

/* ── Header ── */
.header {
    text-align: center;
    margin-bottom: 36px;
}

.badge {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    background: rgba(201,151,58,0.12);
    border: 1px solid rgba(201,151,58,0.3);
    color: var(--gold-lt);
    font-size: 11px;
    font-weight: 500;
    letter-spacing: 1.4px;
    text-transform: uppercase;
    padding: 5px 14px;
    border-radius: 50px;
    margin-bottom: 16px;
}

.badge::before {
    content: '';
    width: 6px; height: 6px;
    border-radius: 50%;
    background: var(--gold);
    animation: pulse 2s ease-in-out infinite;
}

@keyframes pulse {
    0%,100% { opacity:1; transform:scale(1); }
    50%      { opacity:0.5; transform:scale(0.7); }
}

h1 {
    font-family: 'Playfair Display', serif;
    font-size: 28px;
    color: var(--cream);
    line-height: 1.2;
    margin-bottom: 8px;
}

h1 span { color: var(--gold); }

.subtitle {
    font-size: 13px;
    color: var(--muted);
    font-weight: 300;
}

/* ── Divider ── */
.divider {
    height: 1px;
    background: linear-gradient(90deg, transparent, var(--border), transparent);
    margin: 28px 0;
}

/* ── Section labels ── */
.section-label {
    font-size: 10px;
    font-weight: 500;
    letter-spacing: 1.6px;
    text-transform: uppercase;
    color: var(--gold);
    margin-bottom: 16px;
    display: flex;
    align-items: center;
    gap: 10px;
}
.section-label::after {
    content: '';
    flex: 1;
    height: 1px;
    background: var(--border);
}

/* ── Grid ── */
.grid-2 {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 14px;
}

/* ── Field ── */
.field {
    margin-bottom: 14px;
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

.field input,
.field select,
.field textarea {
    width: 100%;
    background: rgba(255,255,255,0.04);
    border: 1px solid rgba(255,255,255,0.09);
    color: var(--cream);
    font-family: 'DM Sans', sans-serif;
    font-size: 14px;
    font-weight: 300;
    padding: 11px 14px;
    border-radius: var(--radius);
    outline: none;
    transition: border-color 0.25s, background 0.25s, box-shadow 0.25s;
    -webkit-appearance: none;
}

.field select {
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%238a9ab5' stroke-width='1.5' fill='none' stroke-linecap='round'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 14px center;
    padding-right: 36px;
    cursor: pointer;
}

.field select option {
    background: var(--navy2);
    color: var(--cream);
}

.field textarea {
    resize: vertical;
    min-height: 100px;
    line-height: 1.6;
}

.field input::placeholder,
.field textarea::placeholder {
    color: rgba(138,154,181,0.45);
}

.field input:focus,
.field select:focus,
.field textarea:focus {
    border-color: rgba(201,151,58,0.55);
    background: rgba(201,151,58,0.05);
    box-shadow: 0 0 0 3px rgba(201,151,58,0.08);
}

/* ── Alerts ── */
.alert {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    padding: 13px 16px;
    border-radius: var(--radius);
    font-size: 13px;
    margin-bottom: 20px;
    animation: fadeUp 0.3s ease both;
}

.alert-success {
    background: rgba(52,199,89,0.1);
    border: 1px solid rgba(52,199,89,0.3);
    color: #5ddb8a;
}

.alert-error {
    background: rgba(255,69,58,0.1);
    border: 1px solid rgba(255,69,58,0.25);
    color: #ff7b74;
}

.alert-icon {
    flex-shrink: 0;
    width: 18px; height: 18px;
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 11px; font-weight: 700;
}

.alert-success .alert-icon { background: rgba(52,199,89,0.2); }
.alert-error   .alert-icon { background: rgba(255,69,58,0.2); }

/* ── Submit ── */
.btn-submit {
    width: 100%;
    padding: 14px;
    background: linear-gradient(135deg, var(--gold) 0%, #b07d22 100%);
    color: var(--navy);
    font-family: 'DM Sans', sans-serif;
    font-size: 14px;
    font-weight: 600;
    letter-spacing: 0.5px;
    border: none;
    border-radius: var(--radius);
    cursor: pointer;
    margin-top: 8px;
    transition: opacity 0.2s, transform 0.2s, box-shadow 0.2s;
    box-shadow: 0 4px 20px rgba(201,151,58,0.3);
    position: relative;
    overflow: hidden;
}

.btn-submit::after {
    content: '';
    position: absolute;
    inset: 0;
    background: rgba(255,255,255,0);
    transition: background 0.2s;
}

.btn-submit:hover {
    opacity: 0.92;
    transform: translateY(-1px);
    box-shadow: 0 8px 28px rgba(201,151,58,0.4);
}

.btn-submit:hover::after { background: rgba(255,255,255,0.06); }
.btn-submit:active { transform: translateY(0); }

/* ── Back link ── */
.back-link {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    margin-top: 20px;
    text-decoration: none;
    color: var(--muted);
    font-size: 13px;
    font-weight: 400;
    transition: color 0.2s;
}

.back-link:hover { color: var(--gold-lt); }

.back-link svg {
    transition: transform 0.2s;
}

.back-link:hover svg { transform: translateX(-3px); }

/* ── Responsive ── */
@media (max-width: 500px) {
    .card { padding: 34px 24px; }
    .grid-2 { grid-template-columns: 1fr; }
    h1 { font-size: 24px; }
}

</style>
</head>
<body>

<div class="card">

    <div class="header">
        <div class="badge">Academic Scholarship</div>
        <h1>Apply for <span>Scholarship</span></h1>
        <p class="subtitle">Complete all fields below to submit your application.</p>
    </div>

    <?php if(isset($success)): ?>
    <div class="alert alert-success">
        <div class="alert-icon">✓</div>
        <span><?= $success ?></span>
    </div>
    <?php endif; ?>

    <?php if(isset($error)): ?>
    <div class="alert alert-error">
        <div class="alert-icon">!</div>
        <span><?= $error ?></span>
    </div>
    <?php endif; ?>

    <form method="POST" autocomplete="off">

        <p class="section-label">Personal Information</p>

        <div class="field">
            <label for="fullname">Full Name</label>
            <input type="text" id="fullname" name="fullname" placeholder="e.g. Juan dela Cruz" required>
        </div>

        <div class="field">
            <label for="contact">Contact Number</label>
            <input type="text" id="contact" name="contact" placeholder="e.g. 09XX XXX XXXX" required>
        </div>

        <div class="field">
            <label for="address">Home Address</label>
            <input type="text" id="address" name="address" placeholder="Province / City / Municipality" required>
        </div>

        <div class="divider"></div>

        <p class="section-label">Academic Details</p>

        <div class="field">
            <label for="course">Course / Program</label>
            <input type="text" id="course" name="course" placeholder="e.g. BS Computer Science" required>
        </div>

        <div class="grid-2">
            <div class="field">
                <label for="year_level">Year Level</label>
                <select id="year_level" name="year_level" required>
                    <option value="">Select year</option>
                    <option>1st Year</option>
                    <option>2nd Year</option>
                    <option>3rd Year</option>
                    <option>4th Year</option>
                </select>
            </div>
            <div class="field">
                <label for="gpa">GPA (1.0 – 5.0)</label>
                <input type="number" id="gpa" name="gpa" step="0.01" min="1" max="5" placeholder="e.g. 1.75" required>
            </div>
        </div>

        <div class="divider"></div>

        <p class="section-label">Financial Information</p>

        <div class="field">
            <label for="family_income">Annual Family Income (₱)</label>
            <input type="number" id="family_income" name="family_income" step="0.01" placeholder="e.g. 180000" required>
        </div>

        <div class="field">
            <label for="reason">Statement of Purpose</label>
            <textarea id="reason" name="reason" placeholder="Why do you deserve this scholarship? Share your story…" required></textarea>
        </div>

        <button type="submit" name="apply" class="btn-submit">Submit Application →</button>

    </form>

    <a href="dashboard.php" class="back-link">
        <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
            <path d="M10 12L6 8l4-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        Back to Dashboard
    </a>

</div>

</body>
</html>