<?php 
$host = "localhost";
$usuario = "root";
$senha = "";
$banco = "gameverse";

//criando conexão
$conn = new mysqli($host, $usuario, $senha, $banco);

//checagem de erro
if($conn->connect_error){
    die("Erro de conexão: ". $conn->connect_error);
}
?>