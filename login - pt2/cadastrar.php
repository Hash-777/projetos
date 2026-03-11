<?php
session_start();
// 1) Segurança: só entra aqui quem está logado
if (!isset($_SESSION['usuario_id'])) {
header("Location: login.php");
exit;
}
require_once 'conexao.php';
$erro = null;
// 2) Só salva no banco quando o formulário for enviado (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
$nome = trim($_POST['nome'] ?? '');
$email = trim($_POST['email'] ?? '');
$telefone = trim($_POST['telefone'] ?? '');
// 3) Validações simples
if ($nome === '' || $email === '' || $telefone === '') {
$erro = "Preencha todos os campos.";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
$erro = "E-mail inválido.";
} else {
// 4) INSERT seguro (prepare + execute)
$stmt = $pdo->prepare(
"INSERT INTO cadastros (usuario_id, nome, email, telefone)
VALUES (?, ?, ?, ?)"
);
$stmt->execute([$_SESSION['usuario_id'], $nome, $email, $telefone]);
header("Location: painel.php");
exit;
}
}
?>
<!doctype html>
<html lang="pt-br">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Cadastrar</title>
<link rel="stylesheet" href="estilo.css">
</head>
<body>
<div class="card">
<h1>Novo Cadastro</h1>
<?php if ($erro): ?>
<div class="alerta"><?= htmlspecialchars($erro) ?></div>
<?php endif; ?>
<form method="post" action="cadastrar.php" autocomplete="off">
<label>Nome</label>
<input type="text" name="nome" required>
<label>E-mail</label>
<input type="email" name="email" required>
<label>Telefone</label>
<input type="text" name="telefone" required>
<button type="submit">Salvar</button>
<a class="btn" href="painel.php">Voltar</a>
</form>
</div>
</body>
</html>