<?php

session_start();
require 'koneksi/koneksi.php';

$id = $_GET['id'] ?? '';

$query = "DELETE FROM tb_menu WHERE id_menu = :id_menu";
$command = $koneksi->prepare($query);
$command->execute([":id_menu" => $id]);
$result = $command->fetch(PDO::FETCH_ASSOC);

header("Location: index.php");
exit;

?>