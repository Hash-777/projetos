<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
header("Location: login.php");
exit;
}
require_once 'conexao.php';
// excluir.php?id=3
$id = (int)($_GET['id'] ?? 0);
// DELETE seguro: só apaga se o registro for do usuário logado
$stmt = $pdo->prepare("DELETE FROM cadastros WHERE id = ? AND usuario_id = ?");
$stmt->execute([$id, $_SESSION['usuario_id']]);
// Volta para o painel
header("Location: painel.php");
exit;