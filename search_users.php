<?php
session_start();
include "db.php";

if (!isset($_SESSION['student_id'])) exit();

$me = $_SESSION['student_id'];
$q = mysqli_real_escape_string($conn, $_GET['q'] ?? '');

if ($q == '') {
    // عرض الأشخاص الذين لديهم تاريخ محادثة معك (الأحدث أولاً)
    $sql = "SELECT students.id, students.first_name, students.last_name, students.image, MAX(messages.created_at) as last_msg
            FROM students 
            JOIN messages ON (messages.sender_id = students.id OR messages.conversation_id = students.id)
            WHERE (messages.sender_id = $me OR messages.conversation_id = $me) 
            AND students.id != $me 
            GROUP BY students.id 
            ORDER BY last_msg DESC LIMIT 15";
} else {
    // البحث في قائمة الطلاب بالاسم أو الرقم الجامعي
    $sql = "SELECT id, first_name, last_name, image FROM students 
            WHERE (university_id LIKE '%$q%' OR first_name LIKE '%$q%' OR last_name LIKE '%$q%') 
            AND id != $me LIMIT 10";
}

$res = mysqli_query($conn, $sql);

if(mysqli_num_rows($res) == 0) {
    echo "<div class='p-4 text-center text-muted'><small>No results found</small></div>";
}

while($u = mysqli_fetch_assoc($res)){
    $fullName = htmlspecialchars($u['first_name'] . " " . $u['last_name']);
    $img = !empty($u['image']) ? "uploads/".$u['image'] : "https://ui-avatars.com/api/?name=".urlencode($u['first_name'])."&background=16A34A&color=fff";
    
    echo "
    <div class='user-item p-3 d-flex align-items-center gap-3 transition-all' 
         style='cursor:pointer; border-bottom: 1px solid rgba(255,255,255,0.03)' 
         onclick='openChat({$u['id']}, \"$fullName\", \"$img\")'>
        
        <div class='position-relative'>
            <img src='$img' style='width:48px; height:48px; border-radius:50%; object-fit:cover; border: 2px solid rgba(22, 163, 74, 0.2);'>
            <span class='position-absolute bottom-0 end-0 p-1 bg-success border border-dark rounded-circle' style='width:12px; height:12px;'></span>
        </div>

        <div class='flex-grow-1 overflow-hidden'>
            <div class='fw-bold text-white text-truncate' style='font-size:0.95rem;'>$fullName</div>
            <div class='d-flex align-items-center gap-1'>
                <small class='text-muted text-truncate' style='font-size:0.75rem;'>Tap to open conversation</small>
            </div>
        </div>
    </div>";
}
?>