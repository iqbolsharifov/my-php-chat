<?php
include 'db.php'; 
session_start(); 
if (!isset($_SESSION['uid'])) exit;

$uid = $_SESSION['uid']; 
$role = $_SESSION['role']; 
$action = $_GET['action'] ?? '';

// 1. Статуси навиштан
if ($action == 'set_typing') {
    $to = (int)$_GET['to'];
    $conn->query("UPDATE users SET last_typing_with=$to, last_typing_time=NOW() WHERE id=$uid");
}
if ($action == 'stop_typing') { 
    $conn->query("UPDATE users SET last_typing_with=0 WHERE id=$uid"); 
}

// 2. Статуси чат
if ($action == 'get_chat_status') {
    $with = (int)$_GET['with'];
    $u = $conn->query("SELECT username, last_typing_with, last_typing_time FROM users WHERE id=$with")->fetch_assoc();
    $is_typing = ($u['last_typing_with'] == $uid && (time() - strtotime($u['last_typing_time'])) < 5);
    echo json_encode(['name' => $u['username'], 'is_typing' => $is_typing]); 
    exit;
}

// 3. Смсҳо ва Дида шуд
if ($action == 'get_msgs') {
    $with = (int)$_GET['with'];
    $conn->query("UPDATE messages SET is_read=1 WHERE sender_id=$with AND receiver_id=$uid");
    $res = $conn->query("SELECT * FROM messages WHERE (sender_id=$uid AND receiver_id=$with) OR (sender_id=$with AND receiver_id=$uid) ORDER BY created_at ASC");
    while($m = $res->fetch_assoc()) {
        $is_my = ($m['sender_id'] == $uid);
        $bg = $is_my ? 'ml-auto bg-indigo-600 text-white rounded-br-none' : 'mr-auto bg-white text-gray-800 rounded-bl-none shadow';
        echo "<div class='msg-bubble relative group max-w-[80%] p-3 rounded-2xl mb-2 $bg'>";
        echo "<p class='text-sm'>{$m['message']}</p>";
        if($is_my) echo "<span class='text-[9px] block text-right opacity-70 mt-1'>".($m['is_read'] ? '✔️✔️' : '✔️')."</span>";
        echo "</div>";
    }
}

// 4. Рӯйхати админка ва Акс
if ($action == 'get_admin_users' && $role == 'admin') {
    $res = $conn->query("SELECT * FROM users WHERE role='user'");
    while($u = $res->fetch_assoc()) {
        echo "<tr class='border-b hover:bg-gray-50'>";
        echo "<td class='p-4'><img src='{$u['photo']}' class='w-12 h-12 rounded-full object-cover border shadow-sm'></td>";
        echo "<td class='p-4 font-bold text-gray-700'>{$u['username']}</td>";
        echo "<td class='p-4 flex gap-2'>";
        echo "<input type='file' id='p_file_{$u['id']}' onchange='uploadPhoto({$u['id']})' class='hidden'>";
        echo "<button onclick='document.getElementById(\"p_file_{$u['id']}\").click()' class='bg-blue-100 text-blue-600 px-3 py-1 rounded font-bold text-xs'>АКС</button>";
        echo "<button onclick='deleteUser({$u['id']})' class='bg-red-100 text-red-600 px-3 py-1 rounded font-bold text-xs'>НЕСТ</button>";
        echo "</td></tr>";
    }
}

// 5. Иловаи корбар
if ($action == 'add_user' && $role == 'admin') {
    $u = $conn->real_escape_string($_GET['u']); 
    $p = password_hash($_GET['p'], PASSWORD_DEFAULT);
    $conn->query("INSERT INTO users (username, password, role) VALUES ('$u', '$p', 'user')");
    echo "OK";
}

// 6. Нест кардани корбар
if ($action == 'del_user' && $role == 'admin') {
    $id = (int)$_GET['id'];
    $conn->query("DELETE FROM users WHERE id = $id");
    echo "OK";
}

// 7. Боргузории Акс (Upload)
if ($action == 'upload_photo' && $role == 'admin') {
    $id = (int)$_POST['user_id'];
    if(isset($_FILES['photo'])) {
        $path = 'uploads/av_' . time() . '_' . $_FILES['photo']['name'];
        if(move_uploaded_file($_FILES['photo']['tmp_name'], $path)) {
            $conn->query("UPDATE users SET photo='$path' WHERE id=$id");
            echo "OK";
        }
    }
}

// 8. Рӯйхати чат
if ($action == 'get_users') {
    $res = $conn->query("SELECT * FROM users WHERE role='user'");
    while($u = $res->fetch_assoc()) {
        echo "<div onclick='openChat({$u['id']}, \"{$u['username']}\")' class='user-item flex items-center gap-3 p-4 hover:bg-indigo-50 cursor-pointer border-b' data-name='{$u['username']}'>";
        echo "<img src='{$u['photo']}' class='w-10 h-10 rounded-full border object-cover shadow-sm'><span class='font-bold text-gray-700'>{$u['username']}</span></div>";
    }
}

// 9. Фиристодани смс
if ($action == 'send') {
    $msg = $conn->real_escape_string($_POST['msg']); $to = (int)$_POST['to'];
    if(!empty($msg)) $conn->query("INSERT INTO messages (sender_id, receiver_id, message) VALUES ($uid, $to, '$msg')");
}
?>