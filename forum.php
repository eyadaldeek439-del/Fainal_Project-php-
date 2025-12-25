<?php
session_start();
include "db.php"; 

// 1. التحقق من الأمان
if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = (int) $_SESSION['student_id'];

// 2. جلب بيانات المستخدم للشريط الجانبي
$user_res = mysqli_query($conn, "SELECT * FROM students WHERE id = $user_id");
$user_data = mysqli_fetch_assoc($user_res);

$sidebar_img = (!empty($user_data['image']) && file_exists("uploads/" . $user_data['image'])) 
               ? "uploads/" . $user_data['image'] 
               : "https://ui-avatars.com/api/?name=" . urlencode($user_data['first_name']) . "&background=16A34A&color=fff";

// 3. معالجة إضافة المنشورات (الطلاب)
if (isset($_POST['add_post'])) {
    $content = mysqli_real_escape_string($conn, $_POST['content']);
    $media_name = "";
    $media_type = "none";

    if (!empty($_FILES['media']['name'])) {
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
        $media_name = time() . "_" . basename($_FILES["media"]["name"]);
        $target_file = $target_dir . $media_name;
        $ext = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        if (move_uploaded_file($_FILES["media"]["tmp_name"], $target_file)) {
            if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif'])) $media_type = 'image';
            elseif (in_array($ext, ['mp4', 'webm', 'mov'])) $media_type = 'video';
        }
    }

    if (!empty($content) || !empty($media_name)) {
        mysqli_query($conn, "INSERT INTO posts (user_id, content, media, media_type) VALUES ($user_id, '$content', '$media_name', '$media_type')");
        header("Location: forum.php"); exit();
    }
}

// 4. معالجة التعليقات
if (isset($_POST['submit_comment'])) {
    $p_id = (int)$_POST['post_id'];
    $comm = mysqli_real_escape_string($conn, $_POST['comment']);
    if (!empty($comm)) {
        mysqli_query($conn, "INSERT INTO comments (post_id, user_id, comment) VALUES ($p_id, $user_id, '$comm')");
    }
    header("Location: forum.php"); exit();
}

// 5. التفاعلات (لايك وحذف)
if (isset($_GET['like'])) {
    $p_id = (int)$_GET['like'];
    $check = mysqli_query($conn, "SELECT * FROM likes WHERE post_id=$p_id AND user_id=$user_id");
    if (mysqli_num_rows($check) == 0) mysqli_query($conn, "INSERT INTO likes (post_id, user_id) VALUES ($p_id, $user_id)");
    else mysqli_query($conn, "DELETE FROM likes WHERE post_id=$p_id AND user_id=$user_id");
    header("Location: forum.php"); exit();
}

// 6. جلب الإعلانات الرسمية (الأحدث أولاً)
$announcements = mysqli_query($conn, "SELECT * FROM announcements ORDER BY created_at DESC LIMIT 2");

// 7. جلب منشورات الطلاب
$all_posts = mysqli_query($conn, "SELECT posts.*, students.first_name, students.last_name, students.image as user_img, students.university_id,
                (SELECT COUNT(*) FROM likes WHERE likes.post_id = posts.id) AS likes_count,
                (SELECT COUNT(*) FROM comments WHERE comments.post_id = posts.id) AS comments_count
                FROM posts JOIN students ON posts.user_id = students.id ORDER BY posts.created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Forum — ZUJ Programmers</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        :root { --primary-light: #16A34A; --dark-bg: #0b0f1a; --card-bg: rgba(30, 41, 59, 0.7); }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: var(--dark-bg); color: #f8fafc; margin: 0; overflow-x: hidden; }
        
        .sidebar { width: 280px; height: 100vh; background: #111827; position: fixed; left: 0; top: 0; padding: 30px 20px; border-right: 1px solid rgba(255, 255, 255, 0.1); z-index: 1000; }
        .sidebar-brand { font-weight: 800; font-size: 1.4rem; color: white; display: flex; align-items: center; gap: 12px; margin-bottom: 40px; text-decoration: none; }
        .nav-link { color: #d3d7dc; padding: 12px 15px; border-radius: 12px; margin-bottom: 8px; display: flex; align-items: center; gap: 12px; transition: 0.3s; text-decoration: none; }
        .nav-link:hover, .nav-link.active { background: rgba(22, 163, 74, 0.1); color: var(--primary-light); }
        
        .main-content { margin-left: 280px; padding: 40px; display: flex; flex-direction: column; align-items: center; }
        .feed { width: 100%; max-width: 650px; }
        
        .card { background: var(--card-bg); backdrop-filter: blur(15px); border-radius: 20px; border: 1px solid rgba(255,255,255,0.1); padding: 22px; margin-bottom: 25px; box-shadow: 0 10px 30px rgba(0,0,0,0.2); }
        
        /* تصميم كرت الإعلان الرسمي */
        .announcement-card {
            border: 2px solid var(--primary-light) !important;
            background: linear-gradient(145deg, rgba(22, 163, 74, 0.1), rgba(11, 15, 26, 0.8));
            position: relative;
            overflow: hidden;
        }
        .announcement-badge {
            position: absolute; top: 15px; right: 20px;
            background: var(--primary-light); color: white;
            padding: 4px 12px; border-radius: 20px; font-size: 11px; font-weight: 800; text-transform: uppercase;
        }

        textarea { width: 100%; background: rgba(15, 23, 42, 0.5); border: 1px solid rgba(255,255,255,0.1); border-radius: 12px; color: #fff; padding: 15px; resize: none; font-size: 15px; }
        .btn-post { background: var(--primary-light); color: #fff; border: none; padding: 10px 28px; border-radius: 25px; cursor: pointer; float: right; margin-top: 10px; font-weight: 600; transition: 0.3s; }
        
        .post-header { display: flex; align-items: center; margin-bottom: 18px; }
        .post-header img { width: 48px; height: 48px; border-radius: 50%; border: 2px solid var(--primary-light); margin-right: 12px; object-fit: cover; }
        .media-box { width: 100%; border-radius: 15px; margin-top: 15px; max-height: 500px; object-fit: cover; border: 1px solid rgba(255,255,255,0.1); }
        
        .actions { border-top: 1px solid rgba(255,255,255,0.1); padding-top: 15px; display: flex; gap: 25px; margin-top: 15px; }
        .actions a { color: #94a3b8; text-decoration: none; font-size: 15px; font-weight: 500; }
        
        .comment-section { margin-top: 18px; background: rgba(15, 23, 42, 0.6); padding: 18px; border-radius: 18px; }
        .comment-item { font-size: 15px; color: #f8fafc; margin-bottom: 8px; border-bottom: 1px solid rgba(255,255,255,0.05); padding-bottom: 5px; }
        .comment-input { width: 100%; background: rgba(11, 15, 26, 0.9); border: 1px solid rgba(255,255,255,0.2); color: #fff; padding: 10px 20px; border-radius: 30px; margin-top: 10px; }

        .logout-btn { background: rgba(239, 68, 68, 0.1); color: #ef4444; padding: 12px; border-radius: 12px; text-decoration: none; display: block; text-align: center; margin-top: auto; }

        @media (max-width: 992px) { .sidebar { display: none; } .main-content { margin-left: 0; } }
    </style>
</head>
<body>

    <aside class="sidebar d-flex flex-column">
        <a href="home.php" class="sidebar-brand">
            <i class="fa-solid fa-code text-success"></i>
            <span>ZUJ Programmers</span>
        </a>
        <nav>
            <a href="home.php" class="nav-link"><i class="fa-solid fa-house"></i> Dashboard</a>
            <a href="forum.php" class="nav-link active"><i class="fa-solid fa-users"></i> Student Forum</a>
            <a href="chat.php" class="nav-link"><i class="fa-solid fa-comments"></i> Community Chat</a>
            <a href="admin_login.php" class="nav-link"><i class="fa-solid fa-shield-halved"></i> Admins</a>
        </nav>
        <div class="mt-auto pb-4">
            <a href="logout.php" class="logout-btn"><i class="fa-solid fa-right-from-bracket me-2"></i> Logout</a>
        </div>
    </aside>

    <main class="main-content">
        <div class="feed">
            <header class="mb-4 text-start">
                <h2 class="fw-bold mb-0">Student Forum</h2>
                <p class="text-white-50">Stay updated with official news and student posts</p>
            </header>

            <?php while($ad = mysqli_fetch_assoc($announcements)): ?>
            <div class="card announcement-card">
                <div class="announcement-badge"><i class="fa-solid fa-circle-check me-1"></i> Official</div>
                <div class="post-header">
                    <img src="https://ui-avatars.com/api/?name=Admin&background=16A34A&color=fff" alt="Admin">
                    <div>
                        <b class="d-block text-success">إدارة مبرمجي الزيتونة</b>
                        <small class="text-white-50">بواسطة المسؤول: <?= $ad['admin_id'] ?></small>
                    </div>
                </div>
                <div class="mb-2" style="font-size: 17px; font-weight: 600; line-height: 1.6;">
                    <?= nl2br(htmlspecialchars($ad['content'])) ?>
                </div>
                <?php if(!empty($ad['media'])): ?>
                    <?php if($ad['media_type'] == 'image'): ?>
                        <img src="uploads/ads/<?= $ad['media'] ?>" class="media-box">
                    <?php elseif($ad['media_type'] == 'video'): ?>
                        <video controls class="media-box"><source src="uploads/ads/<?= $ad['media'] ?>"></video>
                    <?php endif; ?>
                <?php endif; ?>
                <div class="mt-3 pt-2 border-top border-secondary">
                    <small class="text-white-50"><i class="fa-regular fa-clock me-1"></i> نشر في: <?= $ad['created_at'] ?></small>
                </div>
            </div>
            <?php endwhile; ?>

            <div class="card">
                <form method="post" enctype="multipart/form-data">
                    <textarea name="content" rows="3" placeholder="Share something with your friends..."></textarea>
                    <div class="d-flex justify-content-between align-items-center mt-2">
                        <label class="text-white-50" style="cursor:pointer; font-size:14px;">
                            <i class="fa-solid fa-paperclip me-2"></i> Attach Media
                            <input type="file" name="media" accept="image/*,video/*" style="display:none;">
                        </label>
                        <button name="add_post" class="btn-post">Post Now</button>
                    </div>
                </form>
            </div>

            <?php while($post = mysqli_fetch_assoc($all_posts)): ?>
            <div class="card">
                <div class="post-header">
                    <?php 
                        $p_img = (!empty($post['user_img']) && file_exists("uploads/" . $post['user_img'])) 
                                 ? "uploads/" . $post['user_img'] 
                                 : "https://ui-avatars.com/api/?name=" . urlencode($post['first_name']) . "&background=0B5D3B&color=fff";
                    ?>
                    <img src="<?= $p_img ?>" alt="User">
                    <div>
                        <b class="d-block"><?= htmlspecialchars($post['first_name']." ".$post['last_name']) ?></b>
                        <small class="text-white-50">@<?= htmlspecialchars($post['university_id']) ?></small>
                    </div>
                </div>

                <div class="mb-2" style="font-size: 16px; line-height: 1.6;"><?= nl2br(htmlspecialchars($post['content'])) ?></div>

                <?php if(!empty($post['media'])): ?>
                    <?php if($post['media_type'] == 'image'): ?>
                        <img src="uploads/<?= $post['media'] ?>" class="media-box">
                    <?php elseif($post['media_type'] == 'video'): ?>
                        <video controls class="media-box"><source src="uploads/<?= $post['media'] ?>" type="video/mp4"></video>
                    <?php endif; ?>
                <?php endif; ?>

                <div class="actions">
                    <a href="?like=<?= $post['id'] ?>"><i class="fa-regular fa-heart me-1"></i> <?= $post['likes_count'] ?> Likes</a>
                    <span class="text-white-50" style="font-size:15px;"><i class="fa-regular fa-comment me-1"></i> <?= $post['comments_count'] ?> Comments</span>
                    <?php if ($post['user_id'] == $user_id): ?>
                        <a href="?delete=<?= $post['id'] ?>" class="ms-auto text-danger" onclick="return confirm('Delete this post?')"><i class="fa-solid fa-trash-can"></i></a>
                    <?php endif; ?>
                </div>

                <div class="comment-section">
                    <?php
                    $pid = $post['id'];
                    $comments = mysqli_query($conn, "SELECT comments.*, students.first_name FROM comments JOIN students ON comments.user_id = students.id WHERE post_id=$pid ORDER BY created_at ASC");
                    while($c = mysqli_fetch_assoc($comments)): ?>
                        <div class="comment-item">
                            <b><?= htmlspecialchars($c['first_name']) ?>:</b> <?= htmlspecialchars($c['comment']) ?>
                        </div>
                    <?php endwhile; ?>

                    <form method="post">
                        <input type="hidden" name="post_id" value="<?= $post['id'] ?>">
                        <input name="comment" class="comment-input" placeholder="Add a comment..." required>
                        <button type="submit" name="submit_comment" style="display:none;"></button>
                    </form>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </main>
</body>
</html>