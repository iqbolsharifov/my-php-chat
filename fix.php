<?php
include 'db.php';

// Тоза кардани админҳои кӯҳна
$conn->query("DELETE FROM users WHERE role = 'admin'");

// Илова кардани IQBOL бо пароли нав
$admin_un = 'IQBOL';
$admin_pw = password_hash('16022005i', PASSWORD_DEFAULT);
$conn->query("INSERT INTO users (username, password, role) VALUES ('$admin_un', '$admin_pw', 'admin')");

echo "Маълумот нав шуд! Акнун ба саҳифаи логин равед.";
?>