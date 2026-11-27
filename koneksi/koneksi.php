<?php

$host = 'localhost';
$db = 'db_kopi_katalog';
$username = 'root';
$password = '';

$konfig = "mysql:host=$host;dbname=$db;";
try {
    $koneksi = new PDO($konfig, $username, $password);
} catch (\PDOException $e) {
    $error = "Terjadi kesalahan pada " . $e->getMessage();
}

?>