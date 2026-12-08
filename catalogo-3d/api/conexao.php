<?php
// Configurações do banco de dados local (padrão do XAMPP)
$servidor = "localhost";
$usuario_db = "root";
$senha_db = ""; // No XAMPP, a senha padrão do root é vazia
$nome_banco = "catalogo_3d";

try {
    // Cria a conexão usando PDO (forma moderna e segura no PHP)
    $pdo = new PDO("mysql:host=$servidor;dbname=$nome_banco;charset=utf8mb4", $usuario_db, $senha_db);
    // Configura o PDO para mostrar erros caso aconteçam
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $erro) {
    // Se der erro na conexão, retorna um JSON avisando
    header('Content-Type: application/json');
    echo json_encode(["sucesso" => false, "mensagem" => "Erro na conexão com o banco: " . $erro->getMessage()]);
    exit;
}
?>