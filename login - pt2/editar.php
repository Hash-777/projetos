<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
header("Location: login.php");
exit;
}
require_once 'conexao.php';
// 1) Pega o id pela URL: editar.php?id=3
$id = (int)($_GET['id'] ?? 0);
$erro = null;
// 2) Busca o registro, mas só se for do usuário logado (segurança)
$stmt = $pdo->prepare(
"SELECT * FROM cadastros
WHERE id = ? AND usuario_id = ?
LIMIT 1"
);
$stmt->execute([$id, $_SESSION['usuario_id']]);
$cad = $stmt->fetch();
// Se não encontrou, volta para o painel
if (!$cad) {
header("Location: painel.php");
exit;
}
// 3) Se enviou o formulário, faz o UPDATE
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
$nome = trim($_POST['nome'] ?? '');
$email = trim($_POST['email'] ?? '');
$telefone = trim($_POST['telefone'] ?? '');
if ($nome === '' || $email === '' || $telefone === '') {
$erro = "Preencha todos os campos.";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
$erro = "E-mail inválido.";
} else {
$up = $pdo->prepare(
"UPDATE cadastros
SET nome = ?, email = ?, telefone = ?
WHERE id = ? AND usuario_id = ?"
);
$up->execute([$nome, $email, $telefone, $id, $_SESSION['usuario_id']]);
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
<title>Editar</title>
<link rel="stylesheet" href="estilo.css">
</head>
<body>
<div class="card">
<h1>Editar Cadastro</h1>
<?php if ($erro): ?>
<div class="alerta"><?= htmlspecialchars($erro) ?></div>
<?php endif; ?>
<form method="post" action="editar.php?id=<?= $cad['id'] ?>" autocomplete="off">
<label>Nome</label>
<input type="text" name="nome" value="<?= htmlspecialchars($cad['nome']) ?>" required>
<label>E-mail</label>
<input type="email" name="email" value="<?= htmlspecialchars($cad['email']) ?>" required>
<label>Telefone</label>
<input type="text" name="telefone" value="<?= htmlspecialchars($cad['telefone']) ?>" required>
<button type="submit">Atualizar</button>
<a class="btn" href="painel.php">Voltar</a>
</form>
</div>
</body>
</html>