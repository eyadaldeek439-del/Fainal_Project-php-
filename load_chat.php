<?php
session_start();
include "db.php";

if (!isset($_SESSION['student_id'])) { exit("Unauthorized"); }

$me = (int)$_SESSION['student_id'];
$to = isset($_GET['to_id']) ? (int)$_GET['to_id'] : 0;

if ($to == 0) { exit("Select a chat"); }

// الاستعلام لجلب الرسائل بناءً على receiver_id و sender_id كما في قاعدة بياناتك
$sql = "SELECT * FROM messages 
        WHERE (sender_id = $me AND receiver_id = $to) 
           OR (sender_id = $to AND receiver_id = $me) 
        ORDER BY id ASC";

$res = mysqli_query($conn, $sql);

while($m = mysqli_fetch_assoc($res)){
    // تحديد إذا كانت الرسالة من الآدمن (المعرف 2182005) أو معلمة كآدمن
    $isAdmin = ($m['is_admin'] == 1 || $m['sender_id'] == 2182005);
    $isMe = ($m['sender_id'] == $me && !$isAdmin);

    $align = $isMe ? "justify-content-end" : ($isAdmin ? "justify-content-center" : "justify-content-start");
    $class = $isMe ? "bg-success text-white ms-auto" : ($isAdmin ? "bg-danger bg-opacity-10 border border-danger text-white mx-auto text-center" : "bg-dark text-white me-auto");

    echo "<div class='d-flex mb-3 $align'>";
    echo "<div class='p-3 rounded-4 $class' style='max-width: 80%;'>";
    if($isAdmin) echo "<small class='d-block fw-bold text-danger mb-1'>ADMIN MESSAGE</small>";
    echo "<p class='m-0'>" . htmlspecialchars($m['message']) . "</p>";
    echo "</div></div>";
}
?>