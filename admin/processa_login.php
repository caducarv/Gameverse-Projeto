<?php

session_start();
require "../config.php";

// Verifica se veio email e senha
if (!isset($_POST['email']) || !isset($_POST['senha'])) {
    die("Erro: Campos não enviados.");
}

$email = $_POST["email"];
$senha = $_POST["senha"];

// Prepara consulta (MySQLi NÃO usa :email)
$sql = "SELECT * FROM usuarios WHERE email = ? AND admin = 1 LIMIT 1";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Erro na preparação da consulta: " . $conn->error);
}

$stmt->bind_param("s", $email);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $usuario = $result->fetch_assoc();

    // VERIFICA HASH
    if (password_verify($senha, $usuario["senha"])) {
        $_SESSION["admin_id"] = $usuario["id"];
        $_SESSION["admin_nome"] = $usuario["nome"];


        header("Location: index.php");
        exit;
    } else {
        echo "Senha incorreta!";
    }
} else {
    echo "Email não encontrado ou não é admin!";
}
?>
