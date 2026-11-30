
<?php

$host = "localhost";
$username = "root";
$password = "";
$database = "fintrack_db";

$conn = new mysqli($host, $username, $password, $database);

// Mengatur charset agar mendukung UTF-8
$conn->set_charset("utf8mb4");

?>
