<?php
session_start();
include "db.php";

if (isset($_POST['login'])) {
    $university_id = mysqli_real_escape_string($conn, $_POST['university_id']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM students WHERE university_id='$university_id'";
    $res = mysqli_query($conn, $sql);
    $user = mysqli_fetch_assoc($res);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['student_id'] = $user['id'];
        header("Location: home.php");
        exit();
    } else {
        $error = "Invalid University ID or Password";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title>Login — Student Forum</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        :root { --primary: #0B5D3B; --primary-light: #16A34A; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: radial-gradient(circle at top right, #1e293b, #0f172a); color: #f8fafc; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; }
        .login-card { width: 100%; max-width: 420px; background: rgba(30, 41, 59, 0.7); backdrop-filter: blur(20px); border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 30px; padding: 40px; box-shadow: 0 25px 50px rgba(0, 0, 0, 0.5); text-align: center; }
        .university-logo { width: 90px; height: 90px; background: white; border-radius: 50%; padding: 5px; margin: -85px auto 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.3); border: 4px solid #1e293b; object-fit: contain; }
        .form-control { background: rgba(15, 23, 42, 0.5); border: 1px solid rgba(255,255,255,0.1); border-radius: 14px; padding: 14px; color: #fff; }
        .form-control:focus { background: rgba(15, 23, 42, 0.8); border-color: var(--primary-light); color: #fff; box-shadow: none; }
        .btn-login { background: linear-gradient(90deg, var(--primary), var(--primary-light)); border: none; border-radius: 14px; padding: 14px; font-weight: 700; color: #fff; width: 100%; margin-top: 10px; }
        .footer-links { margin-top: 25px; display: flex; justify-content: space-between; font-size: 0.85rem; }
        .footer-links a { color: #94a3b8; text-decoration: none; }
        .alert { border-radius: 15px; font-size: 0.85rem; border: none; }
    </style>
</head>
<body>
    <div class="login-card">
        <img src="images.png" alt="Logo" class="university-logo">
        <div class="mb-4">
            <h2 class="fw-bold">Sign In</h2>
            <p class="text-muted">Access Al-Zaytoonah Student Forum</p>
        </div>
        <?php if(isset($error)): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        <form method="post">
            <div class="mb-3 text-start">
                <label class="form-label ms-1">University ID</label>
                <input type="text" class="form-control" name="university_id" placeholder="e.g. 202310123" required>
            </div>
            <div class="mb-4 text-start">
                <label class="form-label ms-1">Password</label>
                <input type="password" class="form-control" name="password" placeholder="••••••••" required>
            </div>
            <button type="submit" name="login" class="btn btn-login">Login to Portal</button>
        </form>
        <div class="footer-links">
            <a href="register.php">Create Account</a>
            <a href="forgot_password.php">Forgot Password?</a>
        </div>
    </div>
</body>
</html>