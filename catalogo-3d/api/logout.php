<?php
session_start();
session_destroy(); // Destrói a sessão e desloga o usuário
header('Content-Type: application/json');
echo json_encode(["sucesso" => true]);
?>