<?php
session_start();
header('Content-Type: application/json');

// Retorna verdadeiro se o admin estiver logado, falso caso contrário
$logado = isset($_SESSION['admin_logado']) && $_SESSION['admin_logado'] === true;
echo json_encode(["logado" => $logado]);
?>