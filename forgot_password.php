<?php
session_start();
include "db.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title>Reset Password — Student Forum</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: radial-gradient(circle at top left, #1e293b, #0f172a); color: #f8fafc; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; }
        .reset-card { width: 100%; max-width: 450px; background: rgba(30, 41, 59, 0.7); backdrop-filter: blur(20px); border: 1px solid rgba(255,255,255,0.1); border-radius: 30px; padding: 40px; text-align: center; box-shadow: 0 25px 50px rgba(0,0,0,0.5); }
        .university-logo { width: 90px; height: 90px; background: white; border-radius: 50%; padding: 5px; margin: -85px auto 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.3); border: 4px solid #1e293b; object-fit: contain; }
        .form-control { background: rgba(15, 23, 42, 0.5); border: 1px solid rgba(255,255,255,0.1); border-radius: 14px; padding: 14px; color: #fff; }
        .btn-reset { background: linear-gradient(90deg, #0B5D3B, #16A34A); border: none; border-radius: 14px; padding: 14px; font-weight: 700; color: #fff; width: 100%; transition: 0.3s; }
        .back-link { color: #94a3b8; text-decoration: none; font-size: 0.9rem; margin-top: 20px; display: inline-block; }
    </style>
</head>
<body>
    <div class="reset-card">
        <img src="images.png" alt="Logo" class="university-logo">
        <div class="mb-4">
            <h2 class="fw-bold">Forgot Password?</h2>
            <p class="text-muted">Enter your email to receive a reset link</p>
        </div>
        <?php
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = mysqli_real_escape_string($conn, trim($_POST['email'] ?? ''));
            if ($email !== '') {
                $q = mysqli_query($conn, "SELECT id FROM students WHERE email='$email' LIMIT 1");
                if (mysqli_num_rows($q) > 0) {
                    echo '<div class="alert alert-success">Instructions sent! Please check your email.</div>';
                } else {
                    echo '<div class="alert alert-warning">Email address not found.</div>';
                }
            }
        }
        ?>
        <form method="post">
            <div class="mb-3 text-start">
                <label class="form-label ms-1">Registered Email</label>
                <input type="email" class="form-control" name="email" placeholder="example@zuj.edu.jo" required>
            </div>
            <button class="btn btn-reset" type="submit">Send Reset Link</button>
        </form>
        <a href="login.php" class="back-link">← Back to Login</a>
    </div>
</body>
</html>