<?php
session_start();
include "db.php";

/**
 * 1. التحقق من الصلاحيات وأمان الجلسة
 */
if (!isset($_SESSION['admin_auth'])) {
    header("Location: admin_login.php");
    exit();
}
$admin_id = (int)$_SESSION['admin_auth'];

/**
 * 2. صيانة قاعدة البيانات تلقائياً (Auto-Fix)
 * هذا الجزء يفحص ويصلح الجداول لتجنب أخطاء Unknown Column التي ظهرت لك
 */
// التأكد من وجود الجدول أولاً
$conn->query("
    CREATE TABLE IF NOT EXISTS messages (
        id INT AUTO_INCREMENT PRIMARY KEY,
        sender_id INT NOT NULL,
        receiver_id INT NOT NULL,
        message TEXT NOT NULL,
        is_admin TINYINT(1) NOT NULL DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
");

// فحص وإضافة العمود receiver_id إذا كان ناقصاً
$checkReceiver = $conn->query("SHOW COLUMNS FROM messages LIKE 'receiver_id'");
if ($checkReceiver->num_rows == 0) {
    $conn->query("ALTER TABLE messages ADD COLUMN receiver_id INT NOT NULL AFTER sender_id");
}

// فحص وإضافة العمود is_admin إذا كان ناقصاً
$checkIsAdmin = $conn->query("SHOW COLUMNS FROM messages LIKE 'is_admin'");
if ($checkIsAdmin->num_rows == 0) {
    $conn->query("ALTER TABLE messages ADD COLUMN is_admin TINYINT(1) NOT NULL DEFAULT 0 AFTER message");
}

/**
 * 3. معالجة البيانات والطلبات
 */
$selected_user_id = isset($_GET['user_id']) ? (int)$_GET['user_id'] : null;

// معالجة إرسال الرسالة
if (isset($_POST['send_msg']) && $selected_user_id) {
    $msg = trim($_POST['message'] ?? '');
    if ($msg !== '') {
        $stmtIns = $conn->prepare("INSERT INTO messages (sender_id, receiver_id, message, is_admin) VALUES (?, ?, ?, 1)");
        $stmtIns->bind_param("iis", $admin_id, $selected_user_id, $msg);
        $stmtIns->execute();
        $stmtIns->close();
    }
    // إعادة التوجيه (PRG Pattern) لمنع تكرار الإرسال
    header("Location: admin_messages.php?user_id=" . $selected_user_id);
    exit();
}

// جلب قائمة الطلاب للسايدبار
$students = $conn->query("SELECT id, first_name, last_name, university_id FROM students ORDER BY first_name ASC");

// جلب بيانات الطالب المختار والمحادثة
$u_data = null;
$res_msg = null;
if ($selected_user_id) {
    $stmtU = $conn->prepare("SELECT first_name FROM students WHERE id = ?");
    $stmtU->bind_param("i", $selected_user_id);
    $stmtU->execute();
    $u_data = $stmtU->get_result()->fetch_assoc();
    $stmtU->close();

    $stmtM = $conn->prepare("
        SELECT id, sender_id, message, is_admin, created_at 
        FROM messages 
        WHERE (sender_id = ? AND receiver_id = ?) 
           OR (sender_id = ? AND receiver_id = ?) 
        ORDER BY id ASC
    ");
    $stmtM->bind_param("iiii", $admin_id, $selected_user_id, $selected_user_id, $admin_id);
    $stmtM->execute();
    $res_msg = $stmtM->get_result();
    $stmtM->close();
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>لوحة التحكم | الرسائل</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <style>
        :root { --bg: #0f172a; --panel: #1e293b; --accent: #10b981; }
        body { background: var(--bg); color: #f1f5f9; height: 100vh; overflow: hidden; font-family: 'Segoe UI', Tahoma, sans-serif; }
        .wrapper { display: flex; height: 100vh; }
        .sidebar { width: 320px; background: var(--panel); border-left: 1px solid #334155; display: flex; flex-direction: column; }
        .sidebar-header { padding: 20px; background: #111827; border-bottom: 2px solid var(--accent); }
        .user-list { flex: 1; overflow-y: auto; }
        .u-item { padding: 15px 20px; border-bottom: 1px solid #334155; display: flex; align-items: center; gap: 12px; color: #94a3b8; transition: 0.2s; text-decoration: none; }
        .u-item:hover, .u-item.active { background: #334155; color: #fff; border-right: 4px solid var(--accent); }
        .u-avatar { width: 40px; height: 40px; background: #475569; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; }
        .chat-container { flex: 1; display: flex; flex-direction: column; background: var(--bg); position: relative; }
        .chat-header { padding: 15px 25px; background: var(--panel); border-bottom: 1px solid #334155; display: flex; justify-content: space-between; align-items: center; }
        .chat-messages { flex: 1; padding: 20px; overflow-y: auto; display: flex; flex-direction: column; gap: 10px; }
        .bubble { max-width: 75%; padding: 10px 14px; border-radius: 14px; font-size: 15px; color: #fff; line-height: 1.45; position: relative; }
        .bubble.admin { align-self: flex-start; background: #059669; border-bottom-right-radius: 3px; }
        .bubble.student { align-self: flex-end; background: #334155; border-bottom-left-radius: 3px; }
        .meta { font-size: 10px; opacity: 0.7; margin-top: 5px; text-align: left; }
        .chat-input { padding: 16px; background: var(--panel); border-top: 1px solid #334155; }
        .input-wrapper { background: var(--bg); border-radius: 12px; padding: 6px; display: flex; align-items: center; gap: 8px; border: 1px solid #475569; }
        .input-wrapper input { background: transparent; border: none; color: white; padding: 10px; flex: 1; outline: none; }
        .send-btn { background: var(--accent); border: none; color: white; padding: 10px 18px; border-radius: 10px; cursor: pointer; }
    </style>
</head>
<body>

<div class="wrapper">
    <div class="sidebar">
        <div class="sidebar-header">
            <h6 class="m-0"><i class="fas fa-users me-2"></i> المحادثات الطلابية</h6>
        </div>
        <div class="user-list">
            <?php while($row = $students->fetch_assoc()): ?>
                <a href="?user_id=<?= $row['id'] ?>" class="u-item <?= ($selected_user_id == $row['id']) ? 'active' : '' ?>">
                    <div class="u-avatar"><?= mb_substr($row['first_name'], 0, 1, 'UTF-8') ?></div>
                    <div>
                        <div class="fw-bold"><?= htmlspecialchars($row['first_name'] . ' ' . $row['last_name']) ?></div>
                        <small style="font-size: 10px;">ID: <?= htmlspecialchars($row['university_id']) ?></small>
                    </div>
                </a>
            <?php endwhile; ?>
        </div>
    </div>

    <div class="chat-container">
        <?php if ($selected_user_id && $u_data): ?>
            <div class="chat-header">
                <span class="fw-bold">مراسلة: <span class="text-success"><?= htmlspecialchars($u_data['first_name']) ?></span></span>
                <a href="admins.php" class="btn btn-sm btn-outline-light">الرئيسية</a>
            </div>

            <div class="chat-messages" id="chatBox">
                <?php if ($res_msg && $res_msg->num_rows > 0): ?>
                    <?php while($m = $res_msg->fetch_assoc()): ?>
                        <?php $is_me = ((int)$m['is_admin'] === 1); ?>
                        <div class="bubble <?= $is_me ? 'admin' : 'student' ?> shadow-sm">
                            <?= nl2br(htmlspecialchars($m['message'])) ?>
                            <div class="meta"><?= date('H:i', strtotime($m['created_at'])) ?></div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="text-center mt-5 opacity-50">لا توجد رسائل سابقة. ابدأ المحادثة الآن!</div>
                <?php endif; ?>
            </div>

            <form method="POST" class="chat-input">
                <div class="input-wrapper shadow-sm">
                    <input type="text" name="message" placeholder="اكتب رسالتك..." required autocomplete="off">
                    <button name="send_msg" class="send-btn"><i class="fas fa-paper-plane"></i></button>
                </div>
            </form>
        <?php else: ?>
            <div class="h-100 d-flex flex-column align-items-center justify-content-center opacity-25">
                <i class="fas fa-comment-dots fa-5x mb-3"></i>
                <h5>اختر طالباً لبدء المراسلة</h5>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
    // التمرير التلقائي لأسفل الشات
    const box = document.getElementById("chatBox");
    if (box) box.scrollTop = box.scrollHeight;
</script>

</body>
</html>