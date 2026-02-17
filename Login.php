<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>PIDMY Support System | Login</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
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

/* ===== MAIN CONTAINER ===== */
.login-container {
    display: flex;
    width: 90%;
    max-width: 1000px;
    min-height: 500px;
    border-radius: 25px;
    overflow: hidden;
    box-shadow: 0 35px 80px rgba(0,0,0,0.2);
}

/* LEFT IMAGE */
.login-left {
    flex: 1;
    background: url('panasonic.jpg') center/cover no-repeat;
}

/* RIGHT CARD */
.login-card {
    flex: 0 0 35%;
    background: rgba(255,255,255,0.97);
    padding: 50px 35px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    position: relative;
}

/* HERO ICON */
.hero-icon {
    font-size: 60px;
    color: #0a84ff;
    margin-bottom: 20px;
    text-align: center;
}

/* HEADER */
.login-card h2 {
    font-size: 28px;
    margin-bottom: 30px;
    color: #0a2e5c;
    text-align: center;
}

/* ERROR */
.error {
    background: #ffecec;
    color: #d8000c;
    padding: 12px;
    border-radius: 10px;
    margin-bottom: 20px;
    font-size: 14px;
    text-align: center;
}

/* FORM */
label {
    font-size: 14px;
    font-weight: 600;
    color: #333;
    display: block;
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

/* LOGIN BUTTON */
button[type="submit"] {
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

button[type="submit"]:hover {
    background: #4cb3e9;
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(10,132,255,0.5);
}

/* SIMPLE TEXT LINKS */
.login-links {
    margin-top: 20px;
    text-align: center;
    font-size: 14px;
}

.login-links a {
    color: #0a84ff;
    text-decoration: none;
    margin: 0 5px;
    transition: all 0.3s ease;
}

.login-links a:hover {
    text-decoration: underline;
}

/* RESPONSIVE */
@media screen and (max-width: 900px) {
    .login-container {
        flex-direction: column;
        max-height: 95vh;
    }
    .login-left {
        flex: none;
        height: 200px;
    }
    .login-card {
        flex: none;
        width: 90%;
        margin: auto;
        padding: 40px 25px;
    }
}
</style>
</head>
<body>

<div class="login-container">
    <div class="login-left"></div>

    <div class="login-card">
        <i class="fas fa-user-shield hero-icon"></i>
        <h2>PIDMY Support System Login</h2>

        <?php
        if (isset($_SESSION['login_error'])) {
            echo "<div class='error'>{$_SESSION['login_error']}</div>";
            unset($_SESSION['login_error']);
        }
        ?>

        <form method="POST" action="process_login.php">
            <label>Staff ID</label>
            <input type="text" name="staff_id" required>

            <label>Password</label>
            <input type="password" name="password" required>
            
            <button type="submit">Login</button>
        </form>

        <div class="login-links">
            <span>Don't have an account? <a href="register.php">Register</a></span><br> <br/>
            <span><a href="reset_password.php">Forgot Password?</a></span>
        </div>
    </div>
</div>

</body>
</html>
