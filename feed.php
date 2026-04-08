<?php
  // ============================================================
  // DADOS DO PERFIL (futuramente virão do banco de dados)
  // ============================================================
  $perfil = [
    "nome"   => "Tarik Felipe Álvares Pacanhan",
    "handle" => "@pactw.tarik",
    "avatar" => "🤖"
  ];

  // ============================================================
  // POSTS DO FEED (futuramente virão do banco de dados)
  // ============================================================
  $posts = [
    [
      "nome"     => "Austin Kleon",
      "handle"   => "@austin.kleon",
      "avatar"   => "(●'◡'●)",
      "tempo"    => "há 9 minutos",
      "conteudo" => "Já leram Roube como um artista?"
    ],
    [
      "nome"     => "Humorista",
      "handle"   => "@humor.123",
      "avatar"   => "🐥",
      "tempo"    => "há 15 minutos",
      "conteudo" => "Pensando em como resolver essa bagunça"
    ]
  ];
?>
<!DOCTYPE html>
<html lang="pt-br">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Feed</title>
    <link rel="stylesheet" href="../Meu_Site/css/estilo.css">
    <style>
      .msg-erro-post {
        color: red;
        font-size: 0.85rem;
        margin-top: 0.3rem;
        display: none;
      }
    </style>
  </head>
  <body>
    <div class="container">

      <!-- Cabeçalho / Perfil -->
      <header>
        <div class="avatar-placeholder"><?= $perfil["avatar"] ?></div>

        <div class="user-info">
          <label class="user-name"><?= $perfil["nome"] ?></label>
          <label class="user-handle"><?= $perfil["handle"] ?></label>
        </div>

        <!--
          Ao clicar em "Sair", volta para a tela de login (index.php).
          Futuramente aqui entraria o encerramento de sessão: session_destroy().
        -->
        <a href="index.php"><button class="btn-edit">Sair</button></a>
      </header>

      <!-- SIDEBAR -->
      <nav class="sidebar">
        <a href="#" class="nav-item" title="Perfil">👤</a>
        <a href="#" class="nav-item" title="Início">🏚️</a>
        <a href="#" class="nav-item" title="Buscar">🔍</a>
        <a href="#" class="nav-item" title="Criar">➕</a>
      </nav>

      <!-- Formulário do post -->
      <div class="post-form">
        <label for="postInput">Nova publicação</label>
        <input type="text" id="postInput" placeholder="No que você está pensando?"/>
        <!--
          Mensagem de erro exibida via JS quando o campo estiver vazio.
          Começa oculta (display:none) e aparece só se necessário.
        -->
        <span class="msg-erro-post" id="erroPost">⚠️ O campo não pode estar vazio.</span>
        <div class="form-footer">
          <button class="btn-post" id="botaoPostar">Postar</button>
        </div>
      </div>

      <!-- Feed -->
      <div class="feed">
        <span class="feed-title">Publicações</span>
        <div id="feedLista">

          <?php foreach ($posts as $post): ?>
          <div class="post-card">
            <div class="post-autor">
              <div class="avatar-placeholder"><?= $post["avatar"] ?></div>
              <div class="post-info">
                <div class="post-info-topo">
                  <label class="user-name"><?= $post["nome"] ?></label>
                  <label class="post-time">• <?= $post["tempo"] ?></label>
                </div>
                <label class="user-handle"><?= $post["handle"] ?></label>
              </div>
            </div>
            <div class="post-content">
              <p><?= $post["conteudo"] ?></p>
            </div>
            <div class="post-acoes">

              <button class="btn-curtir" data-curtidas="0">❤️ <span>0</span> Curtidas</button>
              <button>🗨️ Comentários</button>
            </div>
          </div>
          <?php endforeach; ?>

        </div>
      </div>

    <script>
      /*
       * Dados do perfil logado — usados para montar o card do novo post.
       * O PHP injeta os valores das variáveis PHP diretamente no JS via <?= ?>.
       */
      const perfilNome   = "<?= $perfil['nome'] ?>";
      const perfilHandle = "<?= $perfil['handle'] ?>";
      const perfilAvatar = "<?= $perfil['avatar'] ?>";

      // ── Referências aos elementos do DOM ──
      const botaoPostar = document.getElementById("botaoPostar");
      const postInput   = document.getElementById("postInput");
      const feedLista   = document.getElementById("feedLista");
      const erroPost    = document.getElementById("erroPost");

      // ============================================================
      // FUNÇÃO: cria e retorna um card de post como elemento HTML
      // ============================================================
      function criarCardPost(nome, handle, avatar, conteudo) {
        /*
          Usamos createElement + innerHTML para montar o card dinamicamente.
          A estrutura segue o mesmo padrão dos cards gerados pelo PHP no feed,
          garantindo consistência visual.
        */
        const card = document.createElement("div");
        card.className = "post-card";
        card.innerHTML = `
          <div class="post-autor">
            <div class="avatar-placeholder">${avatar}</div>
            <div class="post-info">
              <div class="post-info-topo">
                <label class="user-name">${nome}</label>
                <label class="post-time">• agora</label>
              </div>
              <label class="user-handle">${handle}</label>
            </div>
          </div>
          <div class="post-content">
            <p>${conteudo}</p>
          </div>
          <div class="post-acoes">
            <button class="btn-curtir" data-curtidas="0">❤️ <span>0</span> Curtidas</button>
            <button>🗨️ Comentários</button>
          </div>
        `;

        /*
          Registra o evento de curtir no botão recém-criado.
          Precisamos fazer isso aqui pois o botão ainda não existia
          quando o addEventListener global foi registrado.
        */
        card.querySelector(".btn-curtir").addEventListener("click", curtir);

        return card;
      }

      // ============================================================
      // FUNÇÃO: incrementa curtidas ao clicar no botão ❤️
      // ============================================================
      function curtir(event) {
        /*
          event.currentTarget → o botão que foi clicado.
          dataset.curtidas    → lê o atributo data-curtidas do botão.
          parseInt()          → converte a string "0" para número inteiro 0.
        */
        const botao   = event.currentTarget;
        let curtidas  = parseInt(botao.dataset.curtidas) + 1;
        botao.dataset.curtidas = curtidas;

        // Atualiza o número visível dentro do <span> do botão
        botao.querySelector("span").textContent = curtidas;
      }

      // ============================================================
      // EVENTO: clique no botão "Postar"
      // ============================================================
      botaoPostar.addEventListener("click", function () {
        const conteudo = postInput.value.trim();

        // Validação: campo não pode estar vazio
        if (conteudo === "") {
          /*
            Exibe a mensagem de erro (que começa com display:none no CSS).
            Não deixa o post ser criado.
          */
          erroPost.style.display = "block";
          postInput.focus();
          return; // interrompe a função aqui
        }

        // Campo preenchido: esconde o erro (caso estivesse visível)
        erroPost.style.display = "none";

        // Cria o card e insere NO TOPO do feed (antes dos outros posts)
        const novoCard = criarCardPost(perfilNome, perfilHandle, perfilAvatar, conteudo);
        feedLista.insertBefore(novoCard, feedLista.firstChild);

        // Limpa o input após postar
        postInput.value = "";
        postInput.focus();
      });

      // ============================================================
      // EVENTO: curtir nos posts já existentes (gerados pelo PHP)
      // ============================================================
      /*
        Os posts do PHP já estão no DOM quando a página carrega,
        então registramos o evento diretamente em cada botão.
      */
      document.querySelectorAll(".btn-curtir").forEach(function (botao) {
        botao.addEventListener("click", curtir);
      });

      // ============================================================
      // EVENTO: esconde o erro ao começar a digitar novamente
      // ============================================================
      postInput.addEventListener("input", function () {
        if (postInput.value.trim() !== "") {
          erroPost.style.display = "none";
        }
      });
    </script>
  </body>
</html>
