<?php
session_start();
include 'db.php';

// 1. التحقق من الهوية (أدمن أو طالب)
$isAdmin = isset($_SESSION['admin_auth']);
$isStudent = isset($_SESSION['user_id']) && $_SESSION['user_id'] != 0;

if (!$isAdmin && !$isStudent) {
    header("Location: login.php");
    exit();
}

// المستخدم الحالي (الأدمن قيمته 0)
$current_user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 0;

// --- [ عمليات المعالجة ] ---

// أ. الحذف
if (isset($_GET['delete_post'])) {
    $p_id = (int)$_GET['delete_post'];
    if ($isAdmin) {
        mysqli_query($conn, "DELETE FROM posts WHERE id = $p_id");
    } else {
        mysqli_query($conn, "DELETE FROM posts WHERE id = $p_id AND user_id = $current_user_id");
    }
    header("Location: forum.php"); exit();
}

// ب. التعليق
if (isset($_POST['add_comment'])) {
    $p_id = (int)$_POST['post_id'];
    $txt = mysqli_real_escape_string($conn, $_POST['comment_body']);
    if (!empty($txt)) {
        mysqli_query($conn, "INSERT INTO comments (post_id, user_id, comment) VALUES ($p_id, $current_user_id, '$txt')");
    }
    header("Location: forum.php"); exit();
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>ZUJ Hub - المنتدى</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body { background-color: #0b0f1a; color: #f8fafc; font-family: 'Segoe UI', sans-serif; margin: 0; }
        .nav-top { background: #111827; padding: 15px 10%; border-bottom: 1px solid #1f2937; display: flex; justify-content: space-between; align-items: center; position: sticky; top: 0; z-index: 1000; }
        .post-card { width: 90%; max-width: 700px; margin: 25px auto; background: #111827; padding: 25px; border-radius: 20px; border: 1px solid #1f2937; position: relative; }
        .admin-label { background: #dc2626; color: white; padding: 2px 10px; border-radius: 6px; font-size: 11px; margin-right: 10px; }
        .author-name { font-weight: bold; color: #16A34A; font-size: 1.1rem; }
        .delete-btn { position: absolute; left: 20px; top: 20px; color: #ef4444; text-decoration: none; }
        .post-text { margin-top: 15px; line-height: 1.7; color: #cbd5e1; }
        .comment-item { background: rgba(255,255,255,0.03); padding: 10px; border-radius: 10px; margin-top: 8px; font-size: 14px; }
        .comment-input-box { display: flex; gap: 10px; margin-top: 20px; background: #1f2937; padding: 10px; border-radius: 12px; }
        .comment-input-box input { flex: 1; background: transparent; border: none; color: white; outline: none; }
        .btn-send { background: #16A34A; border: none; color: white; padding: 5px 15px; border-radius: 8px; }
        .btn-back { color: white; text-decoration: none; background: #374151; padding: 5px 15px; border-radius: 8px; font-size: 14px; }
    </style>
</head>
<body>

<div class="nav-top">
    <h3 class="m-0 text-success">ZUJ Forum</h3>
    <?php if($isAdmin): ?>
        <a href="admins.php" class="btn-back"><i class="fa-solid fa-gauge me-2"></i> لوحة الإدارة</a>
    <?php else: ?>
        <a href="home.php" class="btn-back">الرئيسية</a>
    <?php endif; ?>
</div>

<?php
$query = "SELECT posts.*, students.first_name, students.last_name 
          FROM posts 
          LEFT JOIN students ON posts.user_id = students.id 
          ORDER BY posts.created_at DESC";
$res = mysqli_query($conn, $query);

while ($p = mysqli_fetch_assoc($res)):
?>
    <div class="post-card">
        <?php if($isAdmin || $p['user_id'] == $current_user_id): ?>
            <a href="?delete_post=<?= $p['id'] ?>" class="delete-btn" onclick="return confirm('حذف؟')"><i class="fa-solid fa-trash-can"></i></a>
        <?php endif; ?>

        <div class="d-flex align-items-center mb-3">
            <span class="author-name">
                <?= $p['user_id'] == 0 ? "الإدارة العامة" : htmlspecialchars($p['first_name']." ".$p['last_name']) ?>
            </span>
            <?php if($p['user_id'] == 0) echo '<span class="admin-label">Admin</span>'; ?>
        </div>

        <div class="post-text"><?= nl2br(htmlspecialchars($p['content'])) ?></div>

        <div class="mt-4 border-top border-secondary pt-3">
            <?php
            $post_id = $p['id'];
            $comments = mysqli_query($conn, "SELECT comments.*, students.first_name FROM comments LEFT JOIN students ON comments.user_id = students.id WHERE post_id = $post_id");
            while($c = mysqli_fetch_assoc($comments)):
            ?>
                <div class="comment-item">
                    <span class="text-success fw-bold"><?= $c['user_id'] == 0 ? "الإدارة" : htmlspecialchars($c['first_name']) ?>:</span>
                    <span class="ms-2"><?= htmlspecialchars($c['comment']) ?></span>
                </div>
            <?php endwhile; ?>
        </div>

        <form class="comment-input-box" method="POST">
            <input type="hidden" name="post_id" value="<?= $p['id'] ?>">
            <input type="text" name="comment_body" placeholder="اكتب تعليقاً..." required>
            <button type="submit" name="add_comment" class="btn-send">إرسال</button>
        </form>
    </div>
<?php endwhile; ?>

</body>
</html>