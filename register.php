<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register Account</title>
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
    background: linear-gradient(135deg, #0a84ff 0%, #4cb3e9 100%);
    display: flex;
    align-items: center;
    justify-content: center;
}

/* ===== REGISTER CARD ===== */
.register-card {
    background: rgba(255,255,255,0.97);
    width: 420px;
    max-width: 95%;
    padding: 50px 35px 40px 35px;
    border-radius: 25px;
    box-shadow: 0 35px 80px rgba(0,0,0,0.2);
    text-align: center;
    transition: transform 0.4s ease, box-shadow 0.4s ease;
    position: relative;
}

.register-card:hover {
    transform: translateY(-7px);
    box-shadow: 0 50px 100px rgba(0,0,0,0.25);
}

/* ===== HERO ICON ===== */
.hero-icon {
    font-size: 60px;
    color: #0a84ff;
    margin-bottom: 20px;
}

/* ===== HEADER ===== */
.register-card h2 {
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

/* ===== BUTTONS ===== */
button {
    width: 100%;
    padding: 14px;
    border-radius: 12px;
    border: none;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
}

/* Register button */
.register-btn {
    background: #0a84ff;
    color: #fff;
    box-shadow: 0 5px 15px rgba(10,132,255,0.4);
    margin-top: 10px;
}

.register-btn:hover {
    background: #4cb3e9;
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(10,132,255,0.5);
}

/* Back to login button */
.back-login-btn {
    background: #fff;
    color: #0a84ff;
    border: 2px solid #0a84ff;
    margin-bottom: 15px;
}

.back-login-btn i {
    font-size: 16px;
}

.back-login-btn:hover {
    background: #0a84ff;
    color: white;
    transform: translateY(-2px);
}
a {
    display: block;
    text-align: center;
    margin-top: 15px;
    color: #0a84ff;
    text-decoration: none;
    font-weight: 600;
}

/* ===== MOBILE ===== */
@media screen and (max-width: 480px) {
    .register-card {
        padding: 35px 20px 30px 20px;
    }
    .hero-icon {
        font-size: 50px;
    }
    .register-card h2 {
        font-size: 26px;
    }
}
</style>
</head>
<body>

<div class="register-card">
    <!-- HERO ICON -->
    <i class="fas fa-user-plus hero-icon"></i>

    <h2>Register Account</h2>

   
    <form method="POST" action="process_register.php">
        <label>Staff ID</label>
        <input type="text" name="staff_id" placeholder="Staff ID" required>

        <label>Full Name</label>
        <input type="text" name="staff_name" placeholder="Full Name" required>

        <label>Department</label>
        <input type="text" name="department" placeholder="Department" required>

        <label>Position</label>
        <input type="text" name="position" placeholder="Position" required>

        <label>Password</label>
        <input type="password" name="password" placeholder="Password" required>

        <label>Confirm Password</label>
        <input type="password" name="confirm_password" placeholder="Confirm Password" required>

        <!-- Register Button -->
        <button type="submit" class="register-btn">
            <i class="fas fa-user-plus"></i> Register
        </button>
    </form>
    <br/>
    <a href="login.php">← Back to Login</a>
</div>

</div>

</body>
</html>


