<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>PIDMY Support System | Reset Password</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
<style>
/* ===== RESET ===== */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Inter', sans-serif;
}

/* ===== BODY ===== */
body {
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    background: linear-gradient(135deg, #0a84ff 0%, #4cb3e9 100%);
}

/* ===== RESET CARD ===== */
.reset-card {
    background: rgba(255,255,255,0.97);
    width: 420px;
    max-width: 95%;
    padding: 50px 35px;
    border-radius: 25px;
    box-shadow: 0 35px 80px rgba(0,0,0,0.2);
    text-align: center;
    transition: transform 0.4s ease, box-shadow 0.4s ease;
}

.reset-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 50px 100px rgba(0,0,0,0.25);
}

/* ===== HERO ICON ===== */
.hero-icon {
    font-size: 60px;
    color: #0a84ff;
    margin-bottom: 20px;
}

/* ===== HEADER ===== */
.reset-card h2 {
    font-size: 28px;
    margin-bottom: 30px;
    color: #0a2e5c;
}

/* ===== FORM ===== */
label {
    font-size: 14px;
    font-weight: 600;
    color: #333;
    display: block;
    text-align: left;
    margin-bottom: 5px;
}

input {
    width: 100%;
    padding: 14px;
    margin-bottom: 20px;
    border-radius: 12px;
    border: 1px solid #ccc;
    font-size: 14px;
    transition: all 0.3s ease;
}

input:focus {
    outline: none;
    border-color: #0a84ff;
    box-shadow: 0 0 12px rgba(10,132,255,0.3);
}

/* ===== BUTTON ===== */
button {
    width: 100%;
    padding: 14px;
    border-radius: 12px;
    border: none;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    background: #0a84ff;
    color: #fff;
    box-shadow: 0 5px 15px rgba(10,132,255,0.4);
    transition: all 0.3s ease;
}

button:hover {
    background: #4cb3e9;
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(10,132,255,0.5);
}

/* ===== ERROR MESSAGE ===== */
.msg {
    text-align: center;
    margin-bottom: 20px;
    font-size: 14px;
    color: #d8000c;
}

/* ===== BACK LINK ===== */
.back-link {
    display: block;
    margin-top: 20px;
    text-align: center;
    color: #0a84ff;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
}

.back-link:hover {
    text-decoration: underline;
}

/* ===== MOBILE ===== */
@media screen and (max-width: 480px) {
    .reset-card {
        padding: 35px 20px;
    }
    .hero-icon {
        font-size: 50px;
    }
    .reset-card h2 {
        font-size: 26px;
    }
}
</style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<div class="reset-card">
    <i class="fas fa-key hero-icon"></i>
    <h2>Reset Password</h2>

    <?php
    if (isset($_SESSION['reset_msg'])) {
        echo "<div class='msg'>{$_SESSION['reset_msg']}</div>";
        unset($_SESSION['reset_msg']);
    }
    ?>

    <form method="POST" action="process_reset_password.php">
        <label>Staff ID</label>
        <input type="text" name="staff_id" required>

        <label>New Password</label>
        <input type="password" name="new_password" required>

        <label>Confirm Password</label>
        <input type="password" name="confirm_password" required>

        <button type="submit">Reset Password</button>
    </form>

    <a href="login.php" class="back-link">← Back to Login</a>
</div>

</body>
</html>

