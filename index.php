<?php
include 'db.php'; session_start();
if (!isset($_SESSION['uid'])) header("Location: login.php");
$uid = $_SESSION['uid']; $role = $_SESSION['role'];
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Чат | IQBOL</title>
</head>
<body class="bg-slate-100 h-screen flex overflow-hidden">
    <audio id="notifSound" src="https://assets.mixkit.co/active_storage/sfx/2354/2354-preview.mp3"></audio>

    <div class="w-80 bg-white border-r flex flex-col shadow-lg">
        <div class="p-5 bg-indigo-700 text-white flex justify-between items-center">
            <span class="font-bold">IQBOL CHAT</span>
            <?php if($role == 'admin'): ?><a href="admin.php" class="text-[10px] bg-white/20 px-2 py-1 rounded">⚙️ ИДОРАКУНӢ</a><?php endif; ?>
        </div>
        <div class="p-3 bg-gray-50 border-b">
            <input type="text" id="searchInput" onkeyup="filterUsers()" placeholder="Ҷустуҷӯ..." class="w-full px-4 py-2 border rounded-xl text-sm outline-none focus:ring-2 focus:ring-indigo-500">
        </div>
        <div id="user-list" class="flex-grow overflow-y-auto"></div>
        <div class="p-4 border-t bg-gray-50 flex justify-between items-center text-xs font-bold text-gray-600">
            <span>👤 <?php echo $_SESSION['un']; ?></span>
            <a href="logout.php" class="text-red-400">Баромад</a>
        </div>
    </div>

    <div class="flex-grow flex flex-col relative">
        <div class="p-4 bg-white shadow-sm border-b flex items-center justify-between">
            <h2 id="chat-title" class="font-bold text-indigo-900">Чат</h2>
        </div>
        <div id="chatbox" class="flex-grow p-6 overflow-y-auto space-y-4 bg-slate-50 flex flex-col"></div>
        
        <div id="emoji-panel" class="hidden absolute bottom-20 left-4 bg-white p-3 shadow-2xl rounded-2xl border flex gap-2">
            <span class="cursor-pointer text-xl" onclick="addEmoji('😊')">😊</span>
            <span class="cursor-pointer text-xl" onclick="addEmoji('😂')">😂</span>
            <span class="cursor-pointer text-xl" onclick="addEmoji('❤️')">❤️</span>
            <span class="cursor-pointer text-xl" onclick="addEmoji('👍')">👍</span>
        </div>

        <form id="msgForm" class="p-4 bg-white border-t flex gap-2 items-center">
            <button type="button" onclick="document.getElementById('emoji-panel').classList.toggle('hidden')" class="text-2xl">😊</button>
            <input type="file" id="fileInput" class="hidden">
            <button type="button" onclick="document.getElementById('fileInput').click()" class="bg-gray-100 p-2 rounded-full">📎</button>
            <input type="text" id="msgText" onkeypress="sendTyping()" class="flex-grow border rounded-full px-5 py-3 outline-none focus:ring-2 focus:ring-indigo-500" placeholder="Нависед...">
            <button type="submit" class="bg-indigo-600 text-white p-4 rounded-full font-bold">➤</button>
        </form>
    </div>

    <script>
        let currentTo = <?php echo ($role == 'admin' ? '0' : '1'); ?>;
        let lastMsgCount = 0;
        let typingTimeout;

        function filterUsers() {
            let input = document.getElementById('searchInput').value.toLowerCase();
            Array.from(document.getElementsByClassName('user-item')).forEach(item => {
                item.style.display = item.getAttribute('data-name').toLowerCase().includes(input) ? "flex" : "none";
            });
        }

        function sendTyping() {
            fetch(`api.php?action=set_typing&to=${currentTo}`);
            clearTimeout(typingTimeout);
            typingTimeout = setTimeout(() => { fetch(`api.php?action=stop_typing`); }, 3000);
        }

        function loadUsers() { fetch('api.php?action=get_users').then(r => r.text()).then(d => { document.getElementById('user-list').innerHTML = d; }); }
        
        function openChat(id, name) { currentTo = id; document.getElementById('chat-title').innerText = name; loadMsgs(true); }

        function loadMsgs(isFirstLoad = false) { 
            if(currentTo == 0) return; 
            
            // Гирифтани статус (Навишта истодааст...)
            fetch(`api.php?action=get_chat_status&with=${currentTo}`).then(r => r.json()).then(status => {
                if(status.is_typing) {
                    document.getElementById('chat-title').innerHTML = `${status.name} <span class="text-green-500 text-xs italic font-normal">навишта истодааст...</span>`;
                } else {
                    document.getElementById('chat-title').innerText = status.name;
                }
            });

            fetch('api.php?action=get_msgs&with=' + currentTo).then(r => r.text()).then(d => { 
                let chatbox = document.getElementById('chatbox');
                let tempDiv = document.createElement('div'); tempDiv.innerHTML = d;
                let currentMsgCount = tempDiv.getElementsByClassName('msg-bubble').length;
                if (currentMsgCount > lastMsgCount && !isFirstLoad) document.getElementById('notifSound').play();
                lastMsgCount = currentMsgCount;
                chatbox.innerHTML = d;
                if(isFirstLoad) chatbox.scrollTop = chatbox.scrollHeight;
            }); 
        }

        function addEmoji(emoji) { document.getElementById('msgText').value += emoji; }

        document.getElementById('msgForm').onsubmit = function(e) {
            e.preventDefault(); let fd = new FormData();
            fd.append('msg', document.getElementById('msgText').value); fd.append('to', currentTo);
            if(document.getElementById('fileInput').files[0]) fd.append('file', document.getElementById('fileInput').files[0]);
            fetch('api.php?action=send', { method: 'POST', body: fd }).then(() => { document.getElementById('msgText').value = ''; loadMsgs(); });
        };

        function deleteMsg(id) { if(confirm('Нест карда шавад?')) fetch('api.php?action=del_msg&id=' + id).then(() => loadMsgs()); }
        setInterval(loadMsgs, 3000); loadUsers();
    </script>
</body>
</html>