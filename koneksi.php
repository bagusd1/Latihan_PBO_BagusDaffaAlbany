<?php
$host = "localhost";
$username = "root";  
$password = "";      
// Ubah bagian ini, sesuaikan persis (perhatikan _ dan -)
$database = "db_latihan_pbo_ti-1d_bagusdaffaalbany"; 

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Koneksi ke database gagal: " . $conn->connect_error);
}
?>