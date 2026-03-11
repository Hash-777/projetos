<?php
// painel.php (versão com CRUD)
session_start();
if (!isset($_SESSION['usuario_id'])) {
header("Location: login.php");
exit;
}
require_once 'conexao.php';
// Lista só os cadastros do usuário logado
$stmt = $pdo->prepare(
"SELECT id, nome, email, telefone, criado_em
FROM cadastros
WHERE usuario_id = ?
ORDER BY id DESC"
);
$stmt->execute([$_SESSION['usuario_id']]);
$lista = $stmt->fetchAll();
?>
<!doctype html>
<html lang="pt-br">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Painel</title>
<link rel="stylesheet" href="estilo.css">
</head>
<body>
<div class="card card-largo">
<h1>Painel</h1>
<p>Bem-vindo, <b><?= htmlspecialchars($_SESSION['usuario']) ?></b>!</p>
<a class="btn" href="cadastrar.php">Novo Cadastro</a>
<a class="btn" href="logout.php">Sair</a>
<h2 style="margin-top: 24px;">Meus Cadastros</h2>
<?php if (count($lista) === 0): ?>
<p class="dica">Você ainda não cadastrou nada.</p>
<?php else: ?>
<table class="tabela">
<thead>
<tr>
<th>Nome</th>
<th>E-mail</th>
<th>Telefone</th>
<th>Criado em</th>
<th>Ações</th>
</tr>
</thead>
<tbody>
<?php foreach ($lista as $item): ?>
<tr>
<td><?= htmlspecialchars($item['nome']) ?></td>
<td><?= htmlspecialchars($item['email']) ?></td>
<td><?= htmlspecialchars($item['telefone']) ?></td>
<td><?= htmlspecialchars($item['criado_em']) ?></td>
<td class="acoes">
<a href="editar.php?id=<?= $item['id'] ?>">Editar</a>
<a href="excluir.php?id=<?= $item['id'] ?>" onclick="return confirm('Deseja excluir este cadastro?')">Excluir</a>
</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
<?php endif; ?>
</div>
</body>
</html>