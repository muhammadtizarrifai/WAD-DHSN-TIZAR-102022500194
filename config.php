<?php
$host = "localhost";
$user = "root";     
$pass = "";         
$dbname = "wad_event_workshop";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>