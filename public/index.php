<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>TechOS — Assistência Técnica</title>
  <link rel="stylesheet" href="css/style.css?v=6">
</head>
<body>
  <header>
    <div>
      <h1>TechOS — Assistência Técnica</h1>
      <small id="usuarioInfo"></small>
    </div>
    <button id="btnLogout" class="btn-small hidden" type="button">Sair</button>
  </header>

  <main>
    <!-- TELA 1: LOGIN -->
    <section id="loginSection" class="card">
      <h2>Acesso ao Sistema</h2>
      <form id="loginForm">
        <div class="form-group">
          <label for="email">E-mail</label>
          <input type="email" id="email" value="samella@techos.com" required>
        </div>
        <div class="form-group">
          <label for="senha">Senha</label>
          <input type="password" id="senha" value="123456" required>
        </div>
        <button type="submit">Entrar</button>
      </form>
      <p id="loginMsg" class="msg-erro"></p>
    </section>

    <!-- TELA 2: PAINEL PRINCIPAL -->
    <section id="appSection" class="hidden">
      <!-- FORMULÁRIOS: CLIENTE, EQUIPAMENTO E OS -->
      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px; margin-bottom: 20px;">
        <div class="card">
          <h2>Cadastrar Cliente</h2>
          <form id="clienteForm">
            <div class="form-group">
              <label for="clienteNome">Nome</label>
              <input type="text" id="clienteNome" required placeholder="Ex.: Maria Souza">
            </div>
            <div class="form-group">
              <label for="clienteTelefone">Telefone</label>
              <input type="text" id="clienteTelefone" placeholder="(81) 98888-7777">
            </div>
            <div class="form-group">
              <label for="clienteDocumento">CPF / CNPJ</label>
              <input type="text" id="clienteDocumento" placeholder="000.000.000-00">
            </div>
            <div class="form-group">
              <label for="clienteEndereco">Endereço</label>
              <input type="text" id="clienteEndereco" placeholder="Belo Jardim - PE">
            </div>
            <button type="submit">Salvar Cliente</button>
          </form>
          <p id="clienteMsg"></p>
        </div>

        <div class="card">
          <h2>Cadastrar Equipamento</h2>
          <form id="equipamentoForm">
            <div class="form-group">
              <label for="equipClienteSelect">Cliente</label>
              <select id="equipClienteSelect" required></select>
            </div>
            <div class="form-group">
              <label for="equipModelo">Modelo</label>
              <input type="text" id="equipModelo" required placeholder="Ex.: Samsung Galaxy A55">
            </div>
            <div class="form-group">
              <label for="equipSerie">Número de Série</label>
              <input type="text" id="equipSerie" placeholder="Opcional">
            </div>
            <div class="form-group">
              <label for="equipObs">Observações</label>
              <input type="text" id="equipObs" placeholder="Ex.: Tela trincada">
            </div>
            <button type="submit">Salvar Equipamento</button>
          </form>
          <p id="equipamentoMsg"></p>
        </div>
      </div>

      <div class="card" style="margin-bottom: 20px;">
        <h2>Nova Ordem de Serviço</h2>
        <form id="osForm">
          <div class="form-group">
            <label for="clienteId">Cliente</label>
            <select id="clienteId" required></select>
          </div>
          <div class="form-group">
            <label for="equipamentoId">Equipamento</label>
            <select id="equipamentoId" required></select>
          </div>
          <div class="form-group">
            <label for="descricaoDefeito">Descrição do Defeito</label>
            <textarea id="descricaoDefeito" rows="3" required placeholder="Ex.: Notebook não liga"></textarea>
          </div>
          <button type="submit">Abrir OS</button>
        </form>
        <p id="osMsg"></p>
      </div>

      <!-- LISTAGEM 1: CLIENTES -->
      <div class="card" style="margin-bottom: 20px;">
        <h2>Clientes Cadastrados</h2>
        <table>
          <thead>
            <tr>
              <th>ID</th>
              <th>Nome</th>
              <th>Telefone</th>
              <th>CPF / CNPJ</th>
              <th>Endereço</th>
            </tr>
          </thead>
          <tbody id="clientesTableBody"></tbody>
        </table>
      </div>

      <!-- LISTAGEM 2: EQUIPAMENTOS -->
      <div class="card" style="margin-bottom: 20px;">
        <h2>Equipamentos Cadastrados</h2>
        <table>
          <thead>
            <tr>
              <th>ID</th>
              <th>Cliente</th>
              <th>Modelo</th>
              <th>Nº Série</th>
              <th>Observações</th>
            </tr>
          </thead>
          <tbody id="equipamentosTableBody"></tbody>
        </table>
      </div>

      <!-- LISTAGEM 3: ORDENS DE SERVIÇO -->
      <div class="card">
        <h2>Ordens de Serviço Cadastradas</h2>
        <p id="listaOsMsg"></p>
        <table>
          <thead>
            <tr>
              <th>ID</th>
              <th>Cliente</th>
              <th>Equipamento</th>
              <th>Defeito</th>
              <th>Preço (R$)</th>
              <th>Status</th>
              <th>Salvar</th>
            </tr>
          </thead>
          <tbody id="osTableBody"></tbody>
        </table>
      </div>
    </section>
  </main>

  <script src="js/app.js?v=6"></script>
</body>
</html>