<?php
// C:\xampp\htdocs\cricket\db_config.php
$conn = new mysqli("localhost", "root", "", "cricket_db");

if ($conn->connect_error) {
    die("Database se connect nahi ho paya: " . $conn->connect_error);
}
?>