// استعلام إرسال رسالة كأدمن (يُستخدم في لوحة التحكم فقط)
mysqli_query($conn, "INSERT INTO messages (conversation_id, sender_id, message, is_admin) 
              VALUES ($student_id, $admin_id, '$admin_msg', 1)");