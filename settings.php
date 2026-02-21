<?php
include 'db.php';
session_start();
if ($_SESSION['role'] !== 'admin') { die("Дастрасӣ маҳдуд аст!"); }

// Навсозии маълумоти корбар
if (isset($_POST['update_user'])) {
    $id = $_POST['user_id'];
    $new_name = $_POST['new_name'];
    
    if (!empty($_FILES['photo']['name'])) {
        $photo_path = 'uploads/profile_' . time() . '_' . $_FILES['photo']['name'];
        move_uploaded_file($_FILES['photo']['tmp_name'], $photo_path);
        $conn->query("UPDATE users SET username='$new_name', photo='$photo_path' WHERE id=$id");
    } else {
        $conn->query("UPDATE users SET username='$new_name' WHERE id=$id");
    }
    header("Location: settings.php?success=1");
}

$users = $conn->query("SELECT * FROM users WHERE role='user'");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Танзимот | IQBOL</title>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-4xl mx-auto">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold">Идоракунии Профилҳо</h1>
            <a href="index.php" class="bg-gray-500 text-white px-4 py-2 rounded">Бозгашт ба чат</a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <?php while($u = $users->fetch_assoc()): ?>
            <div class="bg-white p-4 rounded-xl shadow flex items-center gap-4">
                <img src="<?php echo $u['photo']; ?>" class="w-16 h-16 rounded-full object-cover border">
                <form method="POST" enctype="multipart/form-data" class="flex-grow space-y-2">
                    <input type="hidden" name="user_id" value="<?php echo $u['id']; ?>">
                    <input type="text" name="new_name" value="<?php echo $u['username']; ?>" class="border p-1 w-full rounded">
                    <input type="file" name="photo" class="text-xs">
                    <button name="update_user" type="submit" class="bg-blue-600 text-white text-xs px-3 py-1 rounded">Захира</button>
                </form>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</body>
</html>