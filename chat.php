<?php
session_start();
include "db.php";
if (!isset($_SESSION['student_id'])) { header("Location: login.php"); exit; }
$my_id = $_SESSION['student_id'];

// جلب بيانات المستخدم الحالي للصورة الشخصية
$me_res = mysqli_query($conn, "SELECT * FROM students WHERE id = $my_id");
$me_data = mysqli_fetch_assoc($me_res);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Messenger — ZUJ Programmers</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        :root { --primary: #16A34A; --bg: #0b0f1a; --card: #111827; --border: rgba(255,255,255,0.1); --admin-color: #dc2626; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: var(--bg); color: white; margin: 0; height: 100vh; overflow: hidden; }
        
        .sidebar { width: 280px; height: 100vh; background: #111827; position: fixed; left: 0; top: 0; padding: 30px 20px; border-right: 1px solid var(--border); z-index: 1000; }
        .sidebar-brand { font-weight: 800; font-size: 1.4rem; color: white; display: flex; align-items: center; gap: 12px; margin-bottom: 50px; text-decoration: none; }
        .nav-link { color: #d3d7dc; padding: 12px 15px; border-radius: 12px; margin-bottom: 8px; display: flex; align-items: center; gap: 12px; transition: 0.3s; text-decoration: none; }
        .nav-link.active { background: rgba(22, 163, 74, 0.1); color: #16A34A; }
        
        .main-content { margin-left: 280px; height: 100vh; padding: 20px; display: flex; flex-direction: column; }
        .chat-wrapper { display: flex; height: calc(100vh - 40px); gap: 20px; }
        
        .contacts-panel { width: 320px; background: var(--card); border-radius: 20px; display: flex; flex-direction: column; border: 1px solid var(--border); }
        .chat-panel { flex: 1; background: var(--card); border-radius: 20px; display: flex; flex-direction: column; border: 1px solid var(--border); position: relative; }
        
        #messages { flex: 1; overflow-y: auto; padding: 20px; display: flex; flex-direction: column; gap: 10px; }
        
        /* تصميم الفقاعات */
        .msg { max-width: 70%; padding: 10px 15px; border-radius: 15px; font-size: 0.95rem; line-height: 1.4; }
        .msg.me { align-self: flex-end; background: var(--primary); color: white; border-bottom-right-radius: 2px; }
        .msg.other { align-self: flex-start; background: #1f2937; color: white; border-bottom-left-radius: 2px; }
        
        /* تصميم رسالة الأدمن */
        .msg.admin-style { 
            align-self: center; 
            max-width: 90%; 
            background: rgba(220, 38, 38, 0.15); 
            border: 1px solid var(--admin-color); 
            text-align: center;
            border-radius: 15px;
        }
        .admin-badge { color: var(--admin-color); font-weight: 800; font-size: 0.75rem; display: block; margin-bottom: 5px; }

        #sendForm { padding: 15px; background: #1e293b; border-bottom-left-radius: 20px; border-bottom-right-radius: 20px; display: flex; align-items: center; gap: 12px; }
        .input-group-custom { flex: 1; background: rgba(255,255,255,0.05); border-radius: 12px; display: flex; align-items: center; padding: 5px 15px; }
        #msg_input { background: transparent; border: none; color: white; flex: 1; padding: 10px; outline: none; }
        
        .user-item { padding: 12px 15px; border-bottom: 1px solid var(--border); cursor: pointer; transition: 0.2s; display: flex; align-items: center; gap: 10px; }
        .user-item:hover { background: rgba(255,255,255,0.05); }
        .user-item img { width: 40px; height: 40px; border-radius: 50%; object-fit: cover; }

        @media (max-width: 992px) { .sidebar { display: none; } .main-content { margin-left: 0; } }
    </style>
</head>
<body>

    <aside class="sidebar">
        <a href="home.php" class="sidebar-brand"><i class="fa-solid fa-code text-success"></i><span>ZUJ Programmers</span></a>
        <nav>
            <a href="home.php" class="nav-link"><i class="fa-solid fa-house"></i> Dashboard</a>
            <a href="forum.php" class="nav-link"><i class="fa-solid fa-users"></i> Student Forum</a>
            <a href="chat.php" class="nav-link active"><i class="fa-solid fa-comments"></i> Community Chat</a>
            <a href="admin_login.php" class="nav-link"><i class="fa-solid fa-user-gear"></i> Admins</a>
        </nav>
        <div style="position: absolute; bottom: 30px; width: calc(100% - 40px);">
            <a href="logout.php" class="btn btn-outline-danger btn-sm w-100 py-2 rounded-pill">Logout</a>
        </div>
    </aside>

    <main class="main-content">
        <div class="chat-wrapper">
            <div class="contacts-panel shadow">
                <div class="p-3 border-bottom border-secondary">
                    <h5 class="mb-3 fw-bold">Direct Messages</h5>
                    <div class="p-3">
   <button onclick="openChat(2182005, 'إدارة النظام', 'https://cdn-icons-png.flaticon.com/512/2206/2206368.png')" 
           class="btn btn-danger w-100 rounded-pill py-2 shadow-sm">
      <i class="fa-solid fa-headset me-2"></i> مراسلة الآدمن
   </button>
</div>
                    <input type="text" id="search" class="form-control bg-dark text-white border-0 py-2" placeholder="Search students..." onkeyup="searchUser()">
                </div>
                <div id="user_result" class="overflow-auto flex-1">
                    </div>
            </div>

            <div class="chat-panel shadow">
                <div id="chat_header" class="p-3 border-bottom border-secondary d-none bg-dark rounded-top-4">
                    <div class="d-flex align-items-center gap-3">
                        <div id="header_img"></div>
                        <h6 id="chat_with_name" class="m-0 text-white fw-bold"></h6>
                    </div>
                </div>
                
                <div id="messages">
                    <div class="text-center mt-5 text-muted">
                        <i class="fa-regular fa-comments d-block fs-1 mb-3"></i>
                        Select a student to start a private conversation
                    </div>
                </div>

                <div id="file_preview" class="px-3 py-1 small text-success fw-bold"></div>

                <form id="sendForm" enctype="multipart/form-data">
                    <input type="hidden" name="to_id" id="to_id">
                    
                    <label class="text-white-50" style="cursor:pointer; font-size: 1.2rem;">
                        <i class="fa-solid fa-paperclip"></i>
                        <input type="file" name="file" id="file_input" hidden onchange="previewFile()">
                    </label>

                    <div class="input-group-custom">
                        <input type="text" name="message" id="msg_input" placeholder="Write something..." autocomplete="off">
                    </div>

                    <button type="submit" class="btn btn-success rounded-circle shadow" style="width:48px; height:48px;">
                        <i class="fa-solid fa-paper-plane"></i>
                    </button>
                </form>
            </div>
        </div>
    </main>

<script>
// البحث عن الطلاب
function searchUser() {
    let q = document.getElementById('search').value;
    fetch('search_users.php?q=' + q)
        .then(r => r.text())
        .then(data => { document.getElementById('user_result').innerHTML = data; });
}

window.onload = searchUser;

// فتح محادثة
function openChat(id, name, img) {
    document.getElementById('to_id').value = id;
    document.getElementById('chat_header').classList.remove('d-none');
    document.getElementById('chat_with_name').innerText = name;
    document.getElementById('header_img').innerHTML = `<img src="${img}" style="width:35px; height:35px; border-radius:50%;">`;
    loadMessages();
}

// تحميل الرسائل
function loadMessages() {
    let to_id = document.getElementById('to_id').value;
    if(!to_id) return;
    fetch('load_chat.php?to_id=' + to_id)
        .then(r => r.text())
        .then(data => { 
            let box = document.getElementById('messages');
            let isAtBottom = box.scrollHeight - box.clientHeight <= box.scrollTop + 50;
            box.innerHTML = data;
            if(isAtBottom) box.scrollTop = box.scrollHeight; 
        });
}

// تحديث الرسائل كل 3 ثواني
setInterval(loadMessages, 3000);

// إرسال الرسالة
document.getElementById('sendForm').onsubmit = function(e) {
    e.preventDefault();
    let msgInput = document.getElementById('msg_input');
    let fileInput = document.getElementById('file_input');
    
    if(msgInput.value.trim() == "" && fileInput.files.length == 0) return;

    let formData = new FormData(this);
    fetch('send_message.php', { method: 'POST', body: formData })
    .then(() => {
        msgInput.value = "";
        fileInput.value = "";
        document.getElementById('file_preview').innerText = "";
        loadMessages();
    });
};

function previewFile() {
    let file = document.getElementById('file_input').files[0];
    if(file) document.getElementById('file_preview').innerText = "📎 Ready to send: " + file.name;
}
</script>
</body>
</html>