<?php
session_start();
include "db.php";

// 1. منطق تسجيل الخروج
if (isset($_GET['action']) && $_GET['action'] == 'logout') {
    $_SESSION = array();
    session_destroy();
    header("Location: admin_login.php");
    exit();
}

// 2. حماية الصفحة
if (!isset($_SESSION['admin_auth'])) {
    header("Location: admin_login.php");
    exit();
}

// 3. منطق حذف طالب
if (isset($_GET['delete_user'])) {
    $u_id = (int)$_GET['delete_user'];
    mysqli_query($conn, "DELETE FROM students WHERE id = $u_id");
    header("Location: admins.php"); exit();
}

// 4. منطق حذف منشور
if (isset($_GET['delete_post'])) {
    $p_id = (int)$_GET['delete_post'];
    mysqli_query($conn, "DELETE FROM posts WHERE id = $p_id");
    header("Location: admins.php"); exit();
}

// 5. منطق تعديل منشور
if (isset($_POST['update_post'])) {
    $p_id = (int)$_POST['post_id'];
    $new_content = mysqli_real_escape_string($conn, $_POST['content']);
    mysqli_query($conn, "UPDATE posts SET content = '$new_content' WHERE id = $p_id");
    header("Location: admins.php?status=updated"); exit();
}

// 6. جلب البيانات للإحصائيات والجدول
$total_students = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM students"))['count'];
$total_posts = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM posts"))['count'];

$students = mysqli_query($conn, "SELECT * FROM students ORDER BY id DESC");
$posts = mysqli_query($conn, "SELECT posts.*, students.first_name, students.last_name FROM posts 
                               JOIN students ON posts.user_id = students.id ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard — ZUJ Programmers</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        :root { --bg-dark: #0b0f1a; --sidebar: #111827; --accent: #16A34A; --card-bg: #1e293b; }
        body { background: var(--bg-dark); color: #f8fafc; font-family: 'Segoe UI', sans-serif; margin: 0; }
        
        .sidebar { width: 260px; height: 100vh; background: var(--sidebar); position: fixed; left: 0; padding: 30px 20px; border-right: 1px solid rgba(255,255,255,0.05); }
        .sidebar-brand { font-size: 1.5rem; font-weight: 800; color: var(--accent); margin-bottom: 40px; display: block; text-decoration: none; }
        .nav-link-custom { color: #94a3b8; text-decoration: none; padding: 12px 15px; display: block; border-radius: 12px; margin-bottom: 8px; transition: 0.3s; }
        .nav-link-custom:hover, .nav-link-custom.active { background: rgba(22, 163, 74, 0.1); color: var(--accent); }
        
        .main-content { margin-left: 260px; padding: 40px; }
        .stat-card { background: var(--card-bg); padding: 25px; border-radius: 20px; border: 1px solid rgba(255,255,255,0.05); }
        
        .table-box { background: rgba(30, 41, 59, 0.5); border-radius: 20px; padding: 25px; border: 1px solid rgba(255,255,255,0.05); margin-bottom: 30px; }
        .table { color: white !important; font-size: 14px; }
        .table thead th { border-bottom: 1px solid rgba(255,255,255,0.1); color: #94a3b8; font-size: 11px; text-transform: uppercase; }
        
        .logout-btn { color: #ef4444; border: 1px solid rgba(239, 68, 68, 0.2); padding: 10px; border-radius: 12px; text-decoration: none; display: flex; align-items: center; justify-content: center; gap: 10px; margin-top: 40px; }
        .logout-btn:hover { background: #ef4444; color: white; }
        
        .admin-status-box { background: rgba(30, 41, 59, 0.8); padding: 15px; border-radius: 15px; margin-top: 30px; border: 1px solid rgba(255,255,255,0.05); }
    </style>
</head>
<body>

    <aside class="sidebar">
        <a href="#" class="sidebar-brand"><i class="fa-solid fa-shield-halved"></i> Control Panel</a>
        <nav>
            <a href="admins.php" class="nav-link-custom active"><i class="fa-solid fa-chart-pie me-2"></i> Dashboard</a>
            
            <a href="admin_messages.php" class="nav-link-custom"><i class="fa-solid fa-envelope me-2"></i> Private Messages</a>
            
            <a href="admin_ads.php" class="nav-link-custom"><i class="fa-solid fa-bullhorn me-2"></i> Announcements</a>
            <a href="forum.php" class="nav-link-custom"><i class="fa-solid fa-users me-2"></i> View Forum</a>
            
            <a href="?action=logout" class="logout-btn"><i class="fa-solid fa-right-from-bracket"></i> Sign Out</a>
        </nav>

        <div class="admin-status-box text-center">
            <small class="text-secondary d-block">Admin Logged:</small>
            <span class="fw-bold text-success">ID: <?= $_SESSION['admin_auth'] ?></span>
        </div>
    </aside>

    <main class="main-content">
        <header class="mb-5">
            <h2 class="fw-bold">Admin Overview</h2>
            <p class="text-secondary">Community Management Dashboard</p>
        </header>

        <div class="row g-4 mb-5">
            <div class="col-md-6">
                <div class="stat-card d-flex justify-content-between align-items-center">
                    <div><small class="text-secondary fw-bold">TOTAL STUDENTS</small><h2 class="fw-bold mb-0"><?= $total_students ?></h2></div>
                    <i class="fa-solid fa-user-graduate fs-1 text-success opacity-25"></i>
                </div>
            </div>
            <div class="col-md-6">
                <div class="stat-card d-flex justify-content-between align-items-center">
                    <div><small class="text-secondary fw-bold">TOTAL POSTS SHARED</small><h2 class="fw-bold mb-0"><?= $total_posts ?></h2></div>
                    <i class="fa-solid fa-message fs-1 text-info opacity-25"></i>
                </div>
            </div>
        </div>

        <h5 class="mb-4 fw-bold text-success"><i class="fa-solid fa-users-gear me-2"></i> Registered Students</h5>
        <div class="table-box">
            <table class="table align-middle">
                <thead><tr><th>Name</th><th>University ID</th><th>Email</th><th class="text-center">Action</th></tr></thead>
                <tbody>
                    <?php while($s = mysqli_fetch_assoc($students)): ?>
                    <tr>
                        <td><?= htmlspecialchars($s['first_name'] . " " . $s['last_name']) ?></td>
                        <td class="text-success"><?= $s['university_id'] ?></td>
                        <td class="text-white-50">---</td>
                        <td class="text-center">
                            <a href="?delete_user=<?= $s['id'] ?>" class="text-danger" onclick="return confirm('Delete student?')"><i class="fa-solid fa-trash"></i></a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <h5 class="mt-5 mb-4 fw-bold text-info"><i class="fa-solid fa-layer-group me-2"></i> Manage Forum Content</h5>
        <div class="table-box">
            <table class="table align-middle">
                <thead><tr><th>Author</th><th>Post Content</th><th>Media</th><th class="text-center">Action</th></tr></thead>
                <tbody>
                    <?php while($p = mysqli_fetch_assoc($posts)): ?>
                    <tr>
                        <td><span class="badge bg-dark border border-secondary"><?= htmlspecialchars($p['first_name']) ?></span></td>
                        <td style="white-space: normal; word-break: break-word; max-width: 300px;">
                            <?= nl2br(htmlspecialchars($p['content'])) ?>
                        </td>
                        <td class="text-secondary"><?= $p['media_type'] ? $p['media_type'] : '-' ?></td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-2">
                                <button class="btn btn-sm btn-outline-info" onclick="openEditModal(<?= $p['id'] ?>, `<?= addslashes($p['content']) ?>`)"><i class="fa-solid fa-pen-to-square"></i></button>
                                <a href="?delete_post=<?= $p['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete post?')"><i class="fa-solid fa-trash"></i></a>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </main>

    <div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content bg-dark border-secondary">
                <div class="modal-header border-secondary"><h5 class="modal-title text-info">Edit Post</h5><button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button></div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="post_id" id="modal_post_id">
                        <textarea name="content" id="modal_content" class="form-control bg-secondary text-white border-0" rows="6" required></textarea>
                    </div>
                    <div class="modal-footer border-secondary">
                        <button type="submit" name="update_post" class="btn btn-info w-100 fw-bold">Update Content</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function openEditModal(id, content) {
            document.getElementById('modal_post_id').value = id;
            document.getElementById('modal_content').value = content;
            new bootstrap.Modal(document.getElementById('editModal')).show();
        }
    </script>
</body>
</html>