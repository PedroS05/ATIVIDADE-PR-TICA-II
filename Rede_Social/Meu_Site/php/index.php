<?php

$email_valido = "tarik@email.com";
$senha_valida = "abc@123";

$erro  = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

  $email = isset($_POST["email"]) ? trim($_POST["email"]) : "";
  $senha = isset($_POST["senha"]) ? trim($_POST["senha"]) : "";

  if (empty($email) || empty($senha)) {
    $erro = "Preencha todos os campos.";

  } 
  elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $erro = "Formato de e-mail inválido.";

  } 
  elseif ($email !== $email_valido || $senha !== $senha_valida) {
    $erro = "E-mail ou senha incorretos.";

  } 
  else {
    header("Location: feed.php");
    exit;
  }
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login</title>
  <link rel="stylesheet" href="../Meu_Site/css/estilo.css">

</head>

<body>

  <div class="login-card">

    <h1>🤖 Bem-vindo!</h1>
    <p class="subtitulo">Faça login para acessar o feed</p>

    <form action="cadastro.php" method="post" name="formLogin" accept-charset="UTF-8" autocomplete="on">

      <div>
        <label for="email">E-mail</label>
        <input type="email" id="email" name="email" placeholder="seuemail@exemplo.com" value="<?= htmlspecialchars($email) ?>" required autofocus>
      </div>

      <div>
        <label for="senha">Senha</label>
        <input type="password" id="senha" name="senha" placeholder="••••••" required>
      </div>

      <?php if (!empty($erro)): ?>
        <div class="msg-erro">
          ⚠️ <?= htmlspecialchars($erro) ?>
        </div>
      <?php endif; ?>

      <button type="submit" class="btn-entrar">Entrar</button>

    </form>

    <p class="rodape"> Não tem conta? <a href="cadastro.php">Cadastre-se</a> </p>

  </div>

</body>

</html>