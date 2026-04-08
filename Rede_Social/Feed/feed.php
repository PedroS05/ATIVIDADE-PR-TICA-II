<?php
  $perfil = [
    "nome"   => "Tarik Felipe Álvares Pacanhan",
    "handle" => "@pactw.tarik",
    "avatar" => "🤖"
  ];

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
        color: #c0392b;
        font-size: 0.85rem;
        margin-top: 0.3rem;
        display: none;
      }
    </style>
  </head>
  <body>
    <div class="container">

      <header>
        <div class="avatar-placeholder"><?= $perfil["avatar"] ?></div>

        <div class="user-info">
          <label class="user-name"><?= $perfil["nome"] ?></label>
          <label class="user-handle"><?= $perfil["handle"] ?></label>
        </div>

        <a href="index.php"><button class="btn-edit">Sair</button></a>
      </header>

      <nav class="sidebar">
        <a href="#" class="nav-item" title="Perfil">👤</a>
        <a href="#" class="nav-item" title="Início">🏚️</a>
        <a href="#" class="nav-item" title="Buscar">🔍</a>
        <a href="#" class="nav-item" title="Criar">➕</a>
      </nav>

      <div class="post-form">
        <label for="postInput">Nova publicação</label>
        <input type="text" id="postInput" placeholder="No que você está pensando?"/>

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
      
      const perfilNome   = "<?= $perfil['nome'] ?>";
      const perfilHandle = "<?= $perfil['handle'] ?>";
      const perfilAvatar = "<?= $perfil['avatar'] ?>";

      const botaoPostar = document.getElementById("botaoPostar");
      const postInput   = document.getElementById("postInput");
      const feedLista   = document.getElementById("feedLista");
      const erroPost    = document.getElementById("erroPost");

      function criarCardPost(nome, handle, avatar, conteudo) {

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
        `

        card.querySelector(".btn-curtir").addEventListener("click", curtir);

        return card;
      }

      function curtir(event) {

        const botao   = event.currentTarget;
        let curtidas  = parseInt(botao.dataset.curtidas) + 1;
        botao.dataset.curtidas = curtidas;

        botao.querySelector("span").textContent = curtidas;
      }

      botaoPostar.addEventListener("click", function () {
        const conteudo = postInput.value.trim();

        if (conteudo === "") {

          erroPost.style.display = "block";
          postInput.focus();
          return; 
        }

        erroPost.style.display = "none";

        const novoCard = criarCardPost(perfilNome, perfilHandle, perfilAvatar, conteudo);
        feedLista.insertBefore(novoCard, feedLista.firstChild);

        postInput.value = "";
        postInput.focus();
      });

      document.querySelectorAll(".btn-curtir").forEach(function (botao) {
        botao.addEventListener("click", curtir);
      });

      postInput.addEventListener("input", function () {
        if (postInput.value.trim() !== "") {
          erroPost.style.display = "none";
        }
      });
    </script>
  </body>
</html>
