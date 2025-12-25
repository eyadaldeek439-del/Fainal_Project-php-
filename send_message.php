<?php
session_start();
include "db.php";

// التحقق من تسجيل دخول الطالب
if (!isset($_SESSION['student_id'])) {
    exit("Unauthorized");
}

$from_id = (int)$_SESSION['student_id'];
$to_id = isset($_POST['to_id']) ? (int)$_POST['to_id'] : 0;
$message = isset($_POST['message']) ? mysqli_real_escape_string($conn, $_POST['message']) : '';

// التحقق من وجود رسالة أو ملف
if ($to_id > 0 && ($message != '' || !empty($_FILES['file']['name']))) {
    
    $file_name = "";
    // معالجة رفع الملفات إذا وجدت
    if (!empty($_FILES['file']['name'])) {
        $file_name = time() . "_" . $_FILES['file']['name'];
        move_uploaded_file($_FILES['file']['tmp_name'], "uploads/" . $file_name);
    }

    /**
     * ملاحظة: إذا كان الـ to_id هو 2182005 (رقم الآدمن في صورتك)
     * سيتم تخزين الرسالة بحيث تظهر في لوحة تحكم الآدمن فوراً.
     */
    $sql = "INSERT INTO messages (sender_id, receiver_id, message, is_admin, file) 
            VALUES ($from_id, $to_id, '$message', 0, '$file_name')";

    if (mysqli_query($conn, $sql)) {
        echo "success";
    } else {
        echo "error: " . mysqli_error($conn);
    }
}
?>