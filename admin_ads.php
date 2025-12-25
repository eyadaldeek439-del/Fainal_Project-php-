<?php
session_start();
include "db.php";

if (!isset($_SESSION['admin_auth'])) {
    header("Location: admin_login.php");
    exit();
}

if (isset($_POST['post_ads'])) {
    $admin_id = $_SESSION['admin_auth'];
    $content = mysqli_real_escape_string($conn, $_POST['content']);
    $media_name = "";
    $media_type = "none";

    if (!empty($_FILES['media']['name'])) {
        $target_dir = "uploads/ads/";
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
        $media_name = time() . "_" . basename($_FILES["media"]["name"]);
        move_uploaded_file($_FILES["media"]["tmp_name"], $target_dir . $media_name);
        $ext = strtolower(pathinfo($media_name, PATHINFO_EXTENSION));
        $media_type = in_array($ext, ['jpg', 'jpeg', 'png']) ? 'image' : 'video';
    }

    mysqli_query($conn, "INSERT INTO announcements (admin_id, content, media, media_type) VALUES ('$admin_id', '$content', '$media_name', '$media_type')");
    $success = "تم نشر الإعلان الرسمي بنجاح!";
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>نشر إعلان رسمي | Admin Ads</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body { background: #0b1120; color: white; font-family: 'Cairo', sans-serif; }
        .admin-sidebar { width: 260px; height: 100vh; background: #111827; position: fixed; right: 0; padding: 30px 20px; border-left: 1px solid rgba(255,255,255,0.1); }
        .main-content { margin-right: 260px; padding: 50px; }
        .ads-card { background: rgba(30, 41, 59, 0.5); border-radius: 25px; padding: 40px; border: 1px solid #16A34A; box-shadow: 0 0 20px rgba(22, 163, 74, 0.1); }
        .form-control { background: #0f172a; border: 1px solid #334155; color: white; border-radius: 15px; padding: 15px; }
        .btn-post { background: linear-gradient(45deg, #16A34A, #15803d); border: none; padding: 15px 40px; border-radius: 15px; font-weight: bold; width: 100%; transition: 0.3s; }
        .btn-post:hover { transform: translateY(-3px); box-shadow: 0 10px 20px rgba(22, 163, 74, 0.3); }
        .preview-zone { border: 2px dashed #334155; border-radius: 15px; padding: 20px; text-align: center; margin-bottom: 20px; cursor: pointer; }
    </style>
</head>
<body>

    <aside class="admin-sidebar">
        <h4 class="text-success fw-bold mb-5"><i class="fa-solid fa-bullhorn"></i> لوحة الإعلانات</h4>
        <a href="admins.php" class="btn btn-outline-light w-100 mb-3 text-end"><i class="fa-solid fa-gauge ms-2"></i> لوحة التحكم</a>
        <a href="forum.php" class="btn btn-outline-light w-100 mb-3 text-end"><i class="fa-solid fa-eye ms-2"></i> معاينة المنتدى</a>
        <hr>
        <div class="text-secondary small">متصل الآن كـ: <br><b class="text-white">Admin #<?= $_SESSION['admin_auth'] ?></b></div>
    </aside>

    <main class="main-content">
        <div class="container">
            <h2 class="fw-bold mb-4 text-center">بث إعلان رسمي للمستخدمين</h2>
            
            <?php if(isset($success)) echo "<div class='alert alert-success'>$success</div>"; ?>

            <div class="ads-card mx-auto" style="max-width: 700px;">
                <form method="post" enctype="multipart/form-data">
                    <div class="mb-4">
                        <label class="mb-2">نص الإعلان الرسمي:</label>
                        <textarea name="content" class="form-control" rows="5" placeholder="اكتب تفاصيل الإعلان هنا..." required></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="mb-2">إرفاق صورة أو فيديو (اختياري):</label>
                        <input type="file" name="media" class="form-control" accept="image/*,video/*">
                    </div>

                    <button name="post_ads" class="btn-post">
                        <i class="fa-solid fa-paper-plane ms-2"></i> نشر الإعلان الآن
                    </button>
                </form>
            </div>
        </div>
    </main>

</body>
</html>