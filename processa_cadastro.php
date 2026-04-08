<?php
  /*
   * PROCESSA_CADASTRO.PHP
   * ========================
   * Este arquivo recebe os dados enviados pelo formulário em cadastro.php.
   * Como o formulário usa method="post", acessamos os dados via $_POST.
   *
   * Boas práticas do slide 11:
   *   1. Sempre verificar se o índice existe (isset)
   *   2. Sempre validar os dados inseridos pelo usuário
   *   3. Sempre utilizar o método correto (POST para dados sensíveis)
   */

  // ============================================================
  // 1. VERIFICAR SE O FORMULÁRIO FOI DE FATO ENVIADO VIA POST
  // ============================================================
  /*
    isset($_POST["nome"]) → verifica se o campo "nome" existe no $_POST.
    Isso evita erros caso alguém acesse essa página diretamente no navegador
    sem ter enviado o formulário.
  */
  if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // ============================================================
    // 2. RECUPERAR OS DADOS DO $_POST PELO ATRIBUTO name DO CAMPO
    // ============================================================
    /*
      $_POST["nome"] → recupera o valor do campo com name="nome" em cadastro.php.
      O PHP usa o atributo NAME (não o id!) para identificar cada campo.

      trim() → remove espaços extras no início e no fim da string.
               Ex: "  Tarik  " vira "Tarik"
    */
    $nome       = isset($_POST["nome"])       ? trim($_POST["nome"])       : "";
    $email      = isset($_POST["email"])      ? trim($_POST["email"])      : "";
    $senha      = isset($_POST["senha"])      ? trim($_POST["senha"])      : "";
    $telefone   = isset($_POST["telefone"])   ? trim($_POST["telefone"])   : "";
    $nascimento = isset($_POST["nascimento"]) ? trim($_POST["nascimento"]) : "";
    $cidade     = isset($_POST["cidade"])     ? trim($_POST["cidade"])     : "";
    $bio        = isset($_POST["bio"])        ? trim($_POST["bio"])        : "";
    $genero     = isset($_POST["genero"])     ? trim($_POST["genero"])     : "";

    /*
      Para checkbox com name="interesses[]", o PHP recebe um ARRAY.
      isset() garante que ao menos um foi marcado.
      Caso nenhum tenha sido marcado, usamos um array vazio [].
    */
    $interesses = isset($_POST["interesses"]) ? $_POST["interesses"] : [];

    // ============================================================
    // 3. VALIDAÇÃO DOS DADOS NO SERVIDOR
    // ============================================================
    /*
      O required no HTML impede o envio pelo navegador,
      mas NUNCA confie só no front-end!
      A validação no PHP (servidor) é obrigatória por segurança.
    */
    $erros = [];

    if (empty($nome)) {
      $erros[] = "O campo Nome é obrigatório.";
    }

    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
      /*
        filter_var com FILTER_VALIDATE_EMAIL → valida se o e-mail tem formato correto.
        Ex: "tarik@email.com" → válido | "tarik@" → inválido
      */
      $erros[] = "Informe um e-mail válido.";
    }

    if (empty($senha) || strlen($senha) < 6) {
      /*
        strlen() → conta o número de caracteres.
        Exigimos no mínimo 6 caracteres na senha.
      */
      $erros[] = "A senha deve ter pelo menos 6 caracteres.";
    }

    if (empty($nascimento)) {
      $erros[] = "O campo Data de nascimento é obrigatório.";
    }

    if (empty($cidade)) {
      $erros[] = "Selecione sua cidade.";
    }

    if (empty($genero)) {
      $erros[] = "Selecione seu gênero.";
    }

    // ============================================================
    // 4. EXIBIR RESULTADO
    // ============================================================
    if (!empty($erros)) {
      /*
        Se houver erros, exibe a lista e para a execução.
      */
      echo "<h2>⚠️ Erros encontrados:</h2>";
      echo "<ul>";
      foreach ($erros as $erro) {
        echo "<li>" . htmlspecialchars($erro) . "</li>";
        /*
          htmlspecialchars() → converte caracteres especiais em entidades HTML.
          Isso evita ataques de XSS (injeção de código HTML/JS malicioso).
          Ex: "<script>" vira "&lt;script&gt;" e não executa no navegador.
        */
      }
      echo "</ul>";
      echo "<a href='cadastro.php'>← Voltar ao formulário</a>";

    } else {
      /*
        Dados válidos! Aqui futuramente você salvaria no banco de dados.
        Por enquanto, apenas exibimos os dados recebidos.
      */
      echo "<h2>✅ Cadastro recebido com sucesso!</h2>";
      echo "<p><strong>Nome:</strong> "        . htmlspecialchars($nome)       . "</p>";
      echo "<p><strong>E-mail:</strong> "      . htmlspecialchars($email)      . "</p>";
      echo "<p><strong>Telefone:</strong> "    . htmlspecialchars($telefone)   . "</p>";
      echo "<p><strong>Nascimento:</strong> "  . htmlspecialchars($nascimento) . "</p>";
      echo "<p><strong>Cidade:</strong> "      . htmlspecialchars($cidade)     . "</p>";
      echo "<p><strong>Gênero:</strong> "      . htmlspecialchars($genero)     . "</p>";
      echo "<p><strong>Biografia:</strong> "   . htmlspecialchars($bio)        . "</p>";

      /*
        Como interesses é um ARRAY, usamos implode() para juntar os valores
        em uma string separada por vírgula para exibição.
      */
      if (!empty($interesses)) {
        echo "<p><strong>Interesses:</strong> " . htmlspecialchars(implode(", ", $interesses)) . "</p>";
      } else {
        echo "<p><strong>Interesses:</strong> Nenhum selecionado.</p>";
      }

      echo "<a href='cadastro.php'>← Fazer novo cadastro</a>";
    }

  } else {
    /*
      Se o usuário acessar este arquivo diretamente (sem enviar o formulário),
      redireciona de volta ao formulário.
    */
    header("Location: cadastro.php");
    exit;
  }
?>
