<?php
session_start();
require "config.php";

$email = $_POST["email"];
$senha = $_POST["senha"];


$sql = "SELECT id, nome, senha FROM usuarios WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

// Se NÃO encontrou o e-mail
if ($result->num_rows == 0) {
    echo "<script>alert('E-mail não encontrado!');window.location='login.php';</script>";
    exit;
}

$usuario = $result->fetch_assoc();

// Verifica a senha (hash)
if (!password_verify($senha, $usuario["senha"])) {
    echo "<script>alert('Senha incorreta!');window.location='login.php';</script>";
    exit;
}

// Login correto — salva sessão
$_SESSION["usuario_id"] = $usuario["id"];
$_SESSION["usuario_nome"] = $usuario["nome"];

// Redireciona
echo "<script>alert('Login realizado com sucesso!');window.location='index.php';</script>";
exit;
?>
