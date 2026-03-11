<?php
// criar_usuario.php
require_once 'conexao.php';

$erro = null;
$ok = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $usuario = trim($_POST['usuario'] ?? '');
  $senha   = $_POST['senha'] ?? '';

  if ($usuario === '' || $senha === '') {
    $erro = "Preencha usuário e senha.";
  } else {
    // Verifica se já existe
    $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE usuario = ? LIMIT 1");
    $stmt->execute([$usuario]);

    if ($stmt->fetch()) {
      $erro = "Esse usuário já existe.";
    } else {
      $hash = password_hash($senha, PASSWORD_DEFAULT);

      $stmt = $pdo->prepare("INSERT INTO usuarios (usuario, senha_hash) VALUES (?, ?)");
      $stmt->execute([$usuario, $hash]);

      $ok = "Usuário criado com sucesso! Agora você já pode logar.";
    }
  }
}
?>
<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Criar Usuário</title>
  <link rel="stylesheet" href="estilo.css">
</head>
<body>
  <div class="card">
    <h1>Criar Usuário</h1>

    <?php if ($erro): ?>
      <div class="alerta"><?= htmlspecialchars($erro) ?></div>
    <?php endif; ?>

    <?php if ($ok): ?>
      <div class="sucesso"><?= htmlspecialchars($ok) ?></div>
    <?php endif; ?>

    <form method="post" action="criar_usuario.php" autocomplete="off">
      <label>Usuário</label>
      <input type="text" name="usuario" required>

      <label>Senha</label>
      <input type="password" name="senha" required>

      <button type="submit">Cadastrar</button>
    </form>

    <p class="dica">
      Depois vá para <a href="login.php">login.php</a>.
    </p>
  </div>
</body>
</html>
