
<?php
// db.php — اتصال بقاعدة البيانات مع ترميز utf8mb4 وإظهار أخطاء أثناء التطوير

$host = "localhost";
$user = "root";
$pass = "";
$db   = "student_forum";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// ترميز كامل لدعم العربية والإيموجي
mysqli_set_charset($conn, "utf8mb4");

// أثناء التطوير فقط (احذف 3 الأسطر التالية في الإنتاج)
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
error_reporting(E_ALL);
ini_set('display_errors', 1);
