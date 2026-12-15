<?php
date_default_timezone_set('Asia/Jakarta');

$servername = "localhost";
$username = "root";
$password = "";
$db = "webdailyjournal"; // nama database

// buat koneksi
$conn = new mysqli($servername, $username, $password, $db);

// cek koneksi
if ($conn->connect_error) {
    die("Connection failed : " . $conn->connect_error);
}

//echo "Connected successfully<hr>";
?>
