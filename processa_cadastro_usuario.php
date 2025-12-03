<?php
require "config.php";

$nome     = $_POST["nome"];
$endereco = $_POST["endereco"];
$cpf      = $_POST["cpf"];
$email    = $_POST["email"];
$senha    = $_POST["senha"];

$senhaHash = password_hash($senha, PASSWORD_DEFAULT);

$sql = "INSERT INTO usuarios (nome, endereco, cpf, email, senha, admin)
        VALUES (?, ?, ?, ?, ?, 0)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("sssss", $nome, $endereco, $cpf, $email, $senhaHash);

if ($stmt->execute()) {
    echo "<script>alert('Cadastro realizado! Agora faça login.'); window.location='login.php';</script>";
} else {
    echo "<script>alert('Erro ao cadastrar usuário!'); history.back();</script>";
}
?>
