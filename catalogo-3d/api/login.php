<?php
session_start(); // Inicia a sessão para lembrar que o usuário está logado
header('Content-Type: application/json');
require 'conexao.php';

// Recebe os dados enviados pelo JavaScript
$dados = json_decode(file_get_contents("php://input"), true);
$usuario = $dados['usuario'] ?? '';
$senha = $dados['senha'] ?? '';

// Busca o usuário no banco de dados
$sql = $pdo->prepare("SELECT id, usuario, senha FROM usuarios WHERE usuario = :usuario LIMIT 1");
$sql->bindParam(':usuario', $usuario);
$sql->execute();
$resultado = $sql->fetch(PDO::FETCH_ASSOC);

// Verifica se encontrou o usuário e se a senha confere
if ($resultado && $senha === $resultado['senha']) {
    $_SESSION['admin_logado'] = true;
    $_SESSION['admin_usuario'] = $resultado['usuario'];
    echo json_encode(["sucesso" => true]);
} else {
    echo json_encode(["sucesso" => false, "mensagem" => "Usuário ou senha inválidos!"]);
}
?>