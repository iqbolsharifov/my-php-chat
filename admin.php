<?php
include 'db.php'; session_start();
if ($_SESSION['role'] !== 'admin') die("Маҳдуд аст!");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Админ | IQBOL</title>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-4xl mx-auto">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold text-indigo-800">⚙️ Идоракунӣ</h1>
            <a href="index.php" class="bg-indigo-600 text-white px-6 py-2 rounded-lg shadow">Бозгашт ба Чат</a>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-md mb-8">
            <h2 class="font-bold mb-4">+ Иловаи корбар</h2>
            <div class="flex gap-4">
                <input id="u" type="text" placeholder="Логин" class="border p-3 rounded-xl w-full">
                <input id="p" type="password" placeholder="Парол" class="border p-3 rounded-xl w-full">
                <button onclick="addUser()" class="bg-green-600 text-white px-8 py-3 rounded-xl font-bold">Сохтан</button>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-md overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-gray-50">
                    <tr><th class="p-4">Акс</th><th class="p-4">Ном</th><th class="p-4">Амалҳо</th></tr>
                </thead>
                <tbody id="admin-user-list"></tbody>
            </table>
        </div>
    </div>

    <script>
        function loadUsers() {
            fetch('api.php?action=get_admin_users').then(r => r.text()).then(d => {
                document.getElementById('admin-user-list').innerHTML = d;
            });
        }
        function addUser() {
            let u = document.getElementById('u').value; let p = document.getElementById('p').value;
            if(!u || !p) return alert('Логин ва паролро нависед!');
            fetch(`api.php?action=add_user&u=${u}&p=${p}`).then(() => { 
                document.getElementById('u').value=''; document.getElementById('p').value='';
                loadUsers(); alert('Корбар сохта шуд!');
            });
        }
        function deleteUser(id) {
            if(confirm('Нест карда шавад?')) fetch(`api.php?action=del_user&id=${id}`).then(() => loadUsers());
        }
        function uploadPhoto(id) {
            let fileInput = document.getElementById('p_file_' + id);
            let fd = new FormData();
            fd.append('photo', fileInput.files[0]);
            fd.append('user_id', id);
            fetch('api.php?action=upload_photo', { method: 'POST', body: fd }).then(() => { 
                alert('Акс иваз шуд!'); loadUsers(); 
            });
        }
        loadUsers();
    </script>
</body>
</html>