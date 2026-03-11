<?php
session_start();
require_once 'conexao.php';

$erro = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $usuario = trim($_POST['usuario'] ?? '');
  $senha   = $_POST['senha'] ?? '';

  if ($usuario === '' || $senha === '') {
    $erro = "Preencha usuário e senha.";
  } else {
    $stmt = $pdo->prepare("SELECT id, usuario, senha_hash 
    FROM usuarios WHERE usuario = ? LIMIT 1");
    $stmt->execute([$usuario]);
    $u = $stmt->fetch();

    if ($u && password_verify($senha, $u['senha_hash'])) {
      session_regenerate_id(true);
      $_SESSION['usuario_id'] = $u['id'];
      $_SESSION['usuario'] = $u['usuario'];

      header("Location: painel.php");
      exit;
    } else {
      $erro = "Usuário ou senha inválidos.";
    }
  }
}
?>
<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login</title>
  <link rel="stylesheet" href="estilo.css">
</head>
<body>
  <div class="card">
    <h1>Entrar</h1>

    <?php if ($erro): ?>
      <div class="alerta"><?= htmlspecialchars($erro) ?></div>
    <?php endif; ?>

    <form method="post" action="login.php" autocomplete="off">
      <label>Usuário</label>
      <input type="text" name="usuario" required>

      <label>Senha</label>
      <input type="password" name="senha" required>

      <button type="submit">Acessar</button>
    </form>

    <p class="dica">
      Não tem usuário? <a href="criar_usuario.php">Criar um agora</a>
    </p>
  </div>
</body>
</html>
