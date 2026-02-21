<?php
$conn = new mysqli('localhost', 'root', '', 'chat_db');
if ($conn->connect_error) { die("Error: " . $conn->connect_error); }
if (!is_dir('uploads')) { mkdir('uploads', 0777, true); }
?>