<?php
include 'connection.php';

$id = $_GET['id'];
$stmt = $connection->prepare("DELETE FROM mahasiswa WHERE id=?");
$stmt->execute([$id]);

header("Location: index.php");
?>