<?php
include 'db.php'; session_start();
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $u = $conn->real_escape_string($_POST['u']); $p = $_POST['p'];
    $res = $conn->query("SELECT * FROM users WHERE username='$u'");
    if ($res->num_rows > 0) {
        $user = $res->fetch_assoc();
        if (password_verify($p, $user['password'])) {
            $_SESSION['uid'] = $user['id']; $_SESSION['un'] = $user['username']; $_SESSION['role'] = $user['role'];
            header("Location: index.php"); exit;
        } else { $err = "Парол хато!"; }
    } else { $err = "Корбар ёфт нашуд!"; }
}
?>
<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><script src="https://cdn.tailwindcss.com"></script></head>
<body class="bg-slate-900 h-screen flex items-center justify-center">
    <form method="POST" class="bg-white p-8 rounded-2xl shadow-xl w-96 text-center">
        <h2 class="text-2xl font-bold mb-6 text-indigo-700">IQBOL CHAT</h2>
        <?php if(isset($err)) echo "<p class='text-red-500 mb-4'>$err</p>"; ?>
        <input name="u" type="text" placeholder="Логин" class="w-full border p-3 rounded-xl mb-4 outline-none border-indigo-200">
        <input name="p" type="password" placeholder="Парол" class="w-full border p-3 rounded-xl mb-6 outline-none border-indigo-200">
        <button type="submit" class="w-full bg-indigo-600 text-white p-3 rounded-xl font-bold">ДАРОМАДАН</button>
    </form>
</body>
</html>