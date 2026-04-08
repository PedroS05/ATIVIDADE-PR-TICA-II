<!DOCTYPE html>
<html lang="pt-br">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Cadastro</title>
    <link rel="stylesheet" href="../Meu_Site/css/estilo.css">
  </head>
  <body>
    <div class="container">

      <!--
        FORMULÁRIO DE CADASTRO
        ========================
        action="processa_cadastro.php"
          → Define para onde os dados serão enviados ao clicar em "Enviar".
            O PHP no arquivo processa_cadastro.php vai receber e tratar esses dados.

        method="post"
          → Os dados serão enviados no CORPO da requisição (não na URL).
            Mais seguro para informações sensíveis como senha.
            Sem limitação de tamanho.

        accept-charset="UTF-8"
          → Garante que caracteres especiais (ç, ã, é...) sejam enviados corretamente.

        autocomplete="on"
          → Permite que o navegador sugira preenchimento automático nos campos.

        name="formCadastro"
          → Identifica o formulário no documento (útil para JS futuramente).
      -->
      <form
        action="processa_cadastro.php"
        method="post"
        accept-charset="UTF-8"
        autocomplete="on"
        name="formCadastro"
        id="formCadastro"
        class="post-form"
        title="Formulário de cadastro de usuário">

        <fieldset>
          <!--
            <fieldset> agrupa campos relacionados visualmente.
            <legend>  define o título desse grupo.
          -->
          <legend>Dados pessoais</legend>

          <!--
            <label for="nome"> vincula o rótulo ao campo com id="nome".
            Clicar no label foca o campo automaticamente (acessibilidade).

            type="text"  → campo de texto curto (nome, sobrenome etc.)
            name="nome"  → ESSENCIAL para o PHP! É pelo name que o PHP recupera o valor:
                           $_POST["nome"]
            required     → Campo obrigatório. O navegador bloqueia o envio se estiver vazio.
          -->
          <label for="nome">Nome completo:</label>
          <input
            type="text"
            id="nome"
            name="nome"
            placeholder="Seu nome completo"
            required>

          <!--
            type="email" → valida automaticamente o formato de e-mail (ex: a@b.com).
            PHP recupera com: $_POST["email"]
          -->
          <label for="email">E-mail:</label>
          <input
            type="email"
            id="email"
            name="email"
            placeholder="seuemail@exemplo.com"
            required>

          <!--
            type="password" → oculta os caracteres digitados (aparece como ●●●●).
            PHP recupera com: $_POST["senha"]
          -->
          <label for="senha">Senha:</label>
          <input
            type="password"
            id="senha"
            name="senha"
            placeholder="Crie uma senha"
            required>

          <!--
            type="tel" → campo para telefone.
            PHP recupera com: $_POST["telefone"]
          -->
          <label for="telefone">Telefone:</label>
          <input
            type="tel"
            id="telefone"
            name="telefone"
            placeholder="(00) 00000-0000"
            required>

          <!--
            type="date" → abre um calendário no navegador para o usuário escolher a data.
            PHP recupera com: $_POST["nascimento"]
          -->
          <label for="nascimento">Data de nascimento:</label>
          <input
            type="date"
            id="nascimento"
            name="nascimento"
            required>

        </fieldset>

        <fieldset>
          <legend>Informações adicionais</legend>

          <!--
            <select> → lista suspensa (dropdown).
            <option> → cada opção dentro da lista.
            PHP recupera com: $_POST["cidade"]
            O value de cada <option> é o que chega ao PHP, não o texto visível.
          -->
          <label for="cidade">Cidade:</label>
          <select id="cidade" name="cidade" required>
            <option value="">Selecione sua cidade</option>
            <option value="teofilo_otoni">Teófilo Otoni</option>
            <option value="belo_horizonte">Belo Horizonte</option>
            <option value="outro">Outra</option>
          </select>

          <!--
            <textarea> → campo de texto longo (comentários, bio, mensagens).
            PHP recupera com: $_POST["bio"]
          -->
          <label for="bio">Biografia:</label>
          <textarea
            id="bio"
            name="bio"
            rows="4"
            placeholder="Conte um pouco sobre você..."></textarea>

          <!--
            type="radio" → seleção única entre opções.
            IMPORTANTE: todos do mesmo grupo compartilham o mesmo name="genero".
            PHP recupera com: $_POST["genero"]
            O value é o que chega ao PHP.
          -->
          <label>Gênero:</label>
          <div class="radio-group">
            <label>
              <input type="radio" name="genero" value="masculino" required> Masculino
            </label>
            <label>
              <input type="radio" name="genero" value="feminino"> Feminino
            </label>
            <label>
              <input type="radio" name="genero" value="prefiro_nao_dizer"> Prefiro não dizer
            </label>
          </div>

          <!--
            type="checkbox" → seleção múltipla (o usuário pode marcar mais de um).
            Para receber múltiplos valores no PHP, o name usa [] no final: name="interesses[]"
            PHP recupera com: $_POST["interesses"] → retorna um array com os valores marcados.
          -->
          <label>Interesses:</label>
          <div class="checkbox-group">
            <label>
              <input type="checkbox" name="interesses[]" value="tecnologia"> Tecnologia
            </label>
            <label>
              <input type="checkbox" name="interesses[]" value="musica"> Música
            </label>
            <label>
              <input type="checkbox" name="interesses[]" value="esportes"> Esportes
            </label>
            <label>
              <input type="checkbox" name="interesses[]" value="leitura"> Leitura
            </label>
          </div>

        </fieldset>

        <div class="form-footer">
          <!--
            type="submit" → botão que ENVIA o formulário para o action definido.
            type="reset"  → botão que LIMPA todos os campos do formulário.
          -->
          <input type="reset" value="Limpar">
          <button type="submit" class="btn-post">Cadastrar</button>
        </div>

      </form>

    </div>
  </body>
</html>
