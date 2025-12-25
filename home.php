<?php
session_start();
include "db.php";

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$id = (int) $_SESSION['student_id'];
$res = mysqli_query($conn, "SELECT * FROM students WHERE id = $id");
$user = mysqli_fetch_assoc($res);

// Profile Image Logic
if (!empty($user['image']) && file_exists("uploads/" . $user['image'])) {
    $image = "uploads/" . $user['image'];
} else {
    $image = "https://ui-avatars.com/api/?name=" . urlencode($user['first_name']) . "&background=0B5D3B&color=fff&size=128";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title>Dashboard — ZUJ Programmers</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        :root { --primary: #0B5D3B; --primary-light: #16A34A; --dark-bg: #0b0f1a; --card-bg: rgba(30, 41, 59, 0.7); --text-muted-custom: #d3d7dcff; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #0b0f1a; color: #f8fafc; margin: 0; }
        .sidebar { width: 280px; height: 100vh; background: #111827; position: fixed; left: 0; top: 0; padding: 30px 20px; border-right: 1px solid rgba(255, 255, 255, 0.1); z-index: 1000; }
        .sidebar-brand { font-weight: 800; font-size: 1.4rem; color: white; display: flex; align-items: center; gap: 12px; margin-bottom: 50px; text-decoration: none; }
        .nav-link { color: var(--text-muted-custom); padding: 12px 15px; border-radius: 12px; margin-bottom: 8px; display: flex; align-items: center; gap: 12px; transition: 0.3s; text-decoration: none; }
        .nav-link:hover, .nav-link.active { background: rgba(22, 163, 74, 0.1); color: var(--primary-light); }
        .main-content { margin-left: 280px; padding: 40px; }
        .profile-card { background: var(--card-bg); backdrop-filter: blur(15px); border-radius: 30px; border: 1px solid rgba(255,255,255,0.1); padding: 40px; text-align: center; position: relative; max-width: 600px; margin: 0 auto; box-shadow: 0 20px 40px rgba(0,0,0,0.3); }
        .profile-img { width: 140px; height: 140px; border-radius: 50%; object-fit: cover; border: 4px solid var(--primary-light); padding: 5px; background: #1e293b; }
        .info-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; margin-top: 30px; text-align: left; }
        .info-item { background: rgba(15, 23, 42, 0.5); padding: 15px; border-radius: 15px; border: 1px solid rgba(255, 255, 255, 0.05); }
        
        /* التعديل المطلوب هنا: جعل العناوين بيضاء */
        .info-label { color: #ffffff !important; font-weight: 600; font-size: 0.85rem; opacity: 1 !important; margin-bottom: 4px; display: block; }
        
        .logout-btn { background: rgba(239, 68, 68, 0.1); color: #ef4444; border: 1px solid rgba(239, 68, 68, 0.2); padding: 10px 20px; border-radius: 12px; text-decoration: none; font-weight: 600; transition: 0.3s; }
        .logout-btn:hover { background: #ef4444; color: white; }
        @media (max-width: 992px) { .sidebar { display: none; } .main-content { margin-left: 0; } }
    </style>
</head>
<body>

    <aside class="sidebar">
        <a href="home.php" class="sidebar-brand">
            <i class="fa-solid fa-code text-success"></i>
            <span>ZUJ Programmers</span>
        </a>
        <nav>
            <a href="home.php" class="nav-link active"><i class="fa-solid fa-house"></i> Dashboard</a>
            <a href="forum.php" class="nav-link"><i class="fa-solid fa-users"></i> Student Forum</a>
            <a href="chat.php" class="nav-link"><i class="fa-solid fa-comments"></i> Community Chat</a>
            <a href="admin_login.php" class="nav-link"><i class="fa-solid fa-user-gear"></i> Admins</a>
        </nav>
        <div style="position: absolute; bottom: 30px; width: calc(100% - 40px);">
            <a href="logout.php" class="logout-btn d-block text-center"><i class="fa-solid fa-right-from-bracket me-2"></i> Logout</a>
        </div>
    </aside>

    <main class="main-content">
        <header class="mb-4">
            <h2 class="fw-bold mb-0">Welcome back, <?= htmlspecialchars($user['first_name']) ?>!</h2>
            <p class="text-white-50">Student Profile Overview</p>
        </header>

        <section class="profile-card">
            <img src="<?= $image ?>" class="profile-img mb-3" alt="Profile">
            <h3 class="fw-bold mb-1"><?= htmlspecialchars($user['first_name']." ".$user['last_name']) ?></h3>
            <p class="text-success fw-bold">@<?= htmlspecialchars($user['university_id']) ?></p>

            <div class="info-grid">
                <div class="info-item"><label class="info-label">Email</label><span><?= htmlspecialchars($user['email']) ?></span></div>
                <div class="info-item"><label class="info-label">ID</label><span><?= htmlspecialchars($user['university_id']) ?></span></div>
                <div class="info-item"><label class="info-label">Birthdate</label><span><?= htmlspecialchars($user['birthdate']) ?></span></div>
                <div class="info-item"><label class="info-label">Dept</label><span>Computer Science</span></div>
            </div>
            <div class="mt-4"><a href="profile_edit.php" class="btn btn-outline-light rounded-pill px-4">Edit Profile</a></div>
        </section>
    </main>
</body>
</html>