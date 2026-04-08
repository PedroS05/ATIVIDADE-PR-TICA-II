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

          <legend>Dados pessoais</legend>

          <label for="nome">Nome completo:</label>
          <input
            type="text"
            id="nome"
            name="nome"
            placeholder="Seu nome completo"
            required>

          <label for="email">E-mail:</label>
          <input
            type="email"
            id="email"
            name="email"
            placeholder="seuemail@exemplo.com"
            required>

          <label for="senha">Senha:</label>
          <input
            type="password"
            id="senha"
            name="senha"
            placeholder="Crie uma senha"
            required>


          <label for="telefone">Telefone:</label>
          <input
            type="tel"
            id="telefone"
            name="telefone"
            placeholder="(00) 00000-0000"
            required>

          <label for="nascimento">Data de nascimento:</label>
          <input
            type="date"
            id="nascimento"
            name="nascimento"
            required>

        </fieldset>

        <fieldset>
          <legend>Informações adicionais</legend>

          <label for="cidade">Cidade:</label>
          <select id="cidade" name="cidade" required>
            <option value="">Selecione sua cidade</option>
            <option value="teofilo_otoni">Teófilo Otoni</option>
            <option value="belo_horizonte">Belo Horizonte</option>
            <option value="outro">Outra</option>
          </select>


          <label for="bio">Biografia:</label>
          <textarea
            id="bio"
            name="bio"
            rows="4"
            placeholder="Conte um pouco sobre você..."></textarea>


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

          <input type="reset" value="Limpar">
          <button type="submit" class="btn-post">Cadastrar</button>
        </div>

      </form>

    </div>
  </body>
</html>
