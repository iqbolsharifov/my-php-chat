<?php
$conn = new mysqli('localhost', 'root', '', 'chat_db');
$conn->query("DROP TABLE IF EXISTS messages");
$conn->query("DROP TABLE IF EXISTS users");

$conn->query("CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE,
    password VARCHAR(255),
    photo VARCHAR(255) DEFAULT 'https://cdn-icons-png.flaticon.com/512/149/149071.png',
    role ENUM('user', 'admin') DEFAULT 'user',
    last_typing_with INT DEFAULT 0,
    last_typing_time TIMESTAMP NULL
)");

$conn->query("CREATE TABLE messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sender_id INT, receiver_id INT, message TEXT,
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

$pass = password_hash('16022005i', PASSWORD_DEFAULT);
$conn->query("INSERT INTO users (username, password, role) VALUES ('IQBOL', '$pass', 'admin')");
echo "БАЗА ПУРРА НАВ ШУД!";
?>