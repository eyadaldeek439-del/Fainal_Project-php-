
<?php
session_start();
include "db.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Forgot Password</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    body{ background:#f5f7fb; min-height:100vh; display:flex; align-items:center; justify-content:center; padding:24px; }
    .card{ width:100%; max-width:520px; background:#fff; border:1px solid #e5e7eb; border-radius:16px; box-shadow:0 12px 40px rgba(2,6,23,.08); }
    .card-header{ padding:20px 24px; border-bottom:1px solid #eef2ff; }
    .card-body{ padding:24px; }
    .form-control{ border-radius:10px; }
    .btn-primary{ border-radius:12px; }
    .link{ color:#2563eb; text-decoration:none; font-weight:600; }
    .link:hover{ text-decoration:underline; }
  </style>
</head>
<body>
  <div class="card">
    <div class="card-header">
      <h5 class="mb-0">Forgot Password</h5>
      <small class="text-muted">Enter your email to reset your password</small>
    </div>
    <div class="card-body">
      <?php
      if ($_SERVER['REQUEST_METHOD'] === 'POST') {
          $email = trim($_POST['email'] ?? '');
          if ($email === '') {
              echo '<div class="alert alert-danger">Please enter your email.</div>';
          } else {
              // تحقق وجود الإيميل
              $q = mysqli_query($conn, "SELECT id FROM students WHERE email='$email' LIMIT 1");
              if (mysqli_num_rows($q) === 0) {
                  echo '<div class="alert alert-warning">Email not found.</div>';
              } else {
                  $token   = bin2hex(random_bytes(32)); // 64 char
                  $expires = date('Y-m-d H:i:s', time() + 60 * 60); // 1 ساعة

                  // احذف طلبات قديمة لنفس الإيميل (اختياري)
                  mysqli_query($conn, "DELETE FROM password_resets WHERE email='$email'");

                  // احفظ الطلب الجديد
                  $sql = "INSERT INTO password_resets (email, token, expires_at) VALUES ('$email', '$token', '$expires')";
                  if (mysqli_query($conn, $sql)) {
                      $reset_link = "reset_password.php?token=" . urlencode($token);
                      echo '<div class="alert alert-success">Reset link generated successfully.</div>';
                      echo '<p><a class="link" href="'.$reset_link.'">Open reset page</a></p>';
                  } else {
                      echo '<div class="alert alert-danger">Something went wrong.</div>';
                  }
              }
          }
      }
      ?>
      <form method="post">
        <div class="mb-3">
          <label class="form-label">Email</label>
          <input type="email" class="form-control" name="email" placeholder="example@domain.com" required>
        </div>
        <button class="btn btn-primary w-100">Send Reset Link</button>
      </form>
      <div class="mt-3 text-center">
        <a class="link" href="login.php">Back to Login</a>
      </div>
    </div>
  </div>
</body>
</html>
