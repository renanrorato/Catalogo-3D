<?php
session_start();
header('Content-Type: application/json');
require 'conexao.php';

// Bloqueia o acesso caso alguém tente enviar dados sem estar logado
if (!isset($_SESSION['admin_logado']) || $_SESSION['admin_logado'] !== true) {
    echo json_encode(["sucesso" => false, "mensagem" => "Acesso negado. Faça login primeiro."]);
    exit;
}

// Recebe os campos de texto do formulário
$categoria = trim($_POST['categoria'] ?? '');
$descricao = trim($_POST['descricao'] ?? '');
// Substitui vírgula por ponto caso o usuário digite "35,50"
$valor = str_replace(',', '.', $_POST['valor'] ?? '0');

// Validação básica
if (empty($categoria) || empty($descricao) || empty($valor) || !isset($_FILES['foto'])) {
    echo json_encode(["sucesso" => false, "mensagem" => "Preencha todos os campos e selecione uma foto."]);
    exit;
}

// Tratamento do upload da imagem
$arquivo = $_FILES['foto'];
$extensao = strtolower(pathinfo($arquivo['name'], PATHINFO_EXTENSION));
$extensoes_permitidas = ['jpg', 'jpeg', 'png', 'webp'];

if (!in_array($extensao, $extensoes_permitidas)) {
    echo json_encode(["sucesso" => false, "mensagem" => "Formato inválido. Envie apenas JPG, PNG ou WEBP."]);
    exit;
}

// Gera um nome único para a foto não sobrescrever outras com o mesmo nome
$novo_nome = uniqid("prod_3d_") . "." . $extensao;
$caminho_destino = "../uploads/" . $novo_nome;
$caminho_banco = "uploads/" . $novo_nome; // Caminho relativo para o HTML exibir depois

// Move o arquivo da pasta temporária para a pasta 'uploads'
if (move_uploaded_file($arquivo['tmp_name'], $caminho_destino)) {
    // Salva as informações no banco de dados MySQL
    $sql = $pdo->prepare("INSERT INTO produtos (categoria, descricao, valor, imagem) VALUES (:categoria, :descricao, :valor, :imagem)");
    $sql->bindParam(':categoria', $categoria);
    $sql->bindParam(':descricao', $descricao);
    $sql->bindParam(':valor', $valor);
    $sql->bindParam(':imagem', $caminho_banco);
    
    if ($sql->execute()) {
        echo json_encode(["sucesso" => true, "mensagem" => "Produto 3D cadastrado com sucesso!"]);
    } else {
        echo json_encode(["sucesso" => false, "mensagem" => "Erro ao salvar no banco de dados."]);
    }
} else {
    echo json_encode(["sucesso" => false, "mensagem" => "Erro ao salvar a imagem na pasta uploads."]);
}
?>