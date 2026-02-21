<?php
$conn = new mysqli('localhost', 'root', '', 'chat_db');

// Илова кардани сутуни is_read агар набошад
$conn->query("ALTER TABLE messages ADD COLUMN IF NOT EXISTS is_read TINYINT(1) DEFAULT 0");

// Илова кардани сутунҳо барои Typing
$conn->query("ALTER TABLE users ADD COLUMN IF NOT EXISTS last_typing_with INT DEFAULT 0");
$conn->query("ALTER TABLE users ADD COLUMN IF NOT EXISTS last_typing_time TIMESTAMP NULL");

echo "База бомуваффақият навсозӣ шуд! Акнун чатро санҷед.";
?>