<?php
require 'auth.php';
require 'config.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $conn->prepare("DELETE FROM produtos WHERE id=?");
    $stmt->execute([$id]);
}

header("Location: gerencia.php");
exit;
?>