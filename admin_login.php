<?php
session_start();

// 1. إذا كان الأدمن مسجل دخوله مسبقاً، يتم تحويله تلقائياً للوحة التحكم
if (isset($_SESSION['admin_auth'])) {
    header("Location: admins.php");
    exit();
}

$error = "";

// 2. منطق التحقق من الحسابات الثلاثة المحددة
if (isset($_POST['login_btn'])) {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    // قائمة الحسابات المسموح لها بالدخول (الرقم هو نفسه كلمة المرور)
    $allowed_admins = [
        "2182005" => "2182005",
        "112005"  => "112005",
        "582004"  => "582004"
    ];

    if (array_key_exists($user, $allowed_admins) && $allowed_admins[$user] === $pass) {
        // تخزين رقم الأدمن في الجلسة والتوجه لصفحة الإدارة
        $_SESSION['admin_auth'] = $user;
        header("Location: admins.php");
        exit();
    } else {
        $error = "بيانات الدخول غير صحيحة، يرجى المحاولة مرة أخرى.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — ZUJ Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        :root { --bg: #0b1120; --card: #111827; --accent: #16A34A; }
        body { 
            background: var(--bg); 
            color: white; 
            font-family: 'Segoe UI', sans-serif;
            height: 100vh; display: flex; align-items: center; justify-content: center; margin: 0;
        }
        .login-card {
            background: var(--card);
            padding: 45px;
            border-radius: 28px;
            border: 1px solid rgba(255, 255, 255, 0.05);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            width: 100%; max-width: 420px;
        }
        .header-section i { font-size: 3.5rem; color: var(--accent); }
        .form-control {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: white !important;
            padding: 15px; border-radius: 15px; transition: 0.3s;
        }
        .form-control:focus {
            background: rgba(255, 255, 255, 0.05);
            border-color: var(--accent); box-shadow: none;
        }
        .btn-login {
            background: var(--accent); border: none; padding: 15px;
            border-radius: 15px; font-weight: 700; width: 100%; transition: 0.3s; margin-top: 15px;
        }
        .btn-login:hover { background: #15803d; transform: scale(1.02); }
        .alert-custom {
            background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.2);
            color: #f87171; padding: 12px; border-radius: 12px; font-size: 0.9rem;
        }
    </style>
</head>
<body>

    <div class="login-card text-center">
        <div class="header-section mb-4">
            <i class="fa-solid fa-user-shield mb-3"></i>
            <h3 class="fw-bold m-0">Admin Login</h3>
            <p class="text-secondary small">ZUJ Programmers Management</p>
        </div>

        <?php if($error): ?>
            <div class="alert-custom mb-4">
                <i class="fa-solid fa-circle-exclamation me-2"></i> <?= $error ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3 text-start">
                <label class="small text-secondary mb-1 ms-2">Admin ID</label>
                <input type="text" name="username" class="form-control" placeholder="Enter Admin ID" required>
            </div>
            
            <div class="mb-4 text-start">
                <label class="small text-secondary mb-1 ms-2">Password</label>
                <input type="password" name="password" class="form-control" placeholder="••••••••" required>
            </div>

            <button type="submit" name="login_btn" class="btn btn-login">
                Login to Panel <i class="fa-solid fa-chevron-right ms-2 small"></i>
            </button>
        </form>

        <div class="mt-4 pt-2">
            <a href="home.php" class="text-secondary text-decoration-none small">
                <i class="fa-solid fa-arrow-left me-1"></i> Return to Site
            </a>
        </div>
    </div>

</body>
</html>