<?php
header('Content-Type: application/json');
require 'conexao.php';

// Verifica se foi passado algum filtro de categoria na URL (ex: listar_produtos.php?categoria=Brinquedos)
$categoria = $_GET['categoria'] ?? 'Todas';

if ($categoria === 'Todas' || empty($categoria)) {
    // Busca todos os produtos, dos mais recentes para os mais antigos
    $sql = $pdo->query("SELECT * FROM produtos ORDER BY id DESC");
} else {
    // Busca apenas os produtos da categoria selecionada
    $sql = $pdo->prepare("SELECT * FROM produtos WHERE categoria = :categoria ORDER BY id DESC");
    $sql->bindParam(':categoria', $categoria);
    $sql->execute();
}

$produtos = $sql->fetchAll(PDO::FETCH_ASSOC);

// Também busca todas as categorias únicas cadastradas para montar o filtro automaticamente
$sql_cat = $pdo->query("SELECT DISTINCT categoria FROM produtos ORDER BY categoria ASC");
$categorias = $sql_cat->fetchAll(PDO::FETCH_COLUMN);

echo json_encode([
    "produtos" => $produtos,
    "categorias" => $categorias
]);
?>