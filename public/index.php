<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>TechOS (PHP) — Gestão de Ordens de Serviço</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <header>
    <h1>TechOS — Assistência Técnica (PHP + MySQL)</h1>
    <button id="btnLogout" class="hidden" style="width: auto;">Sair</button>
  </header>

  <main>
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
      <p id="loginMsg" style="margin-top: 0.75rem; color: #b91c1c;"></p>
    </section>

    <section id="appSection" class="hidden">
      <div class="card" style="margin-bottom: 1.5rem;">
        <h2>Nova Ordem de Serviço</h2>
        <form id="osForm">
          <div class="form-group">
            <label for="clienteId">ID do Cliente</label>
            <input type="number" id="clienteId" value="1" required min="1">
          </div>
          <div class="form-group">
            <label for="equipamentoId">ID do Equipamento</label>
            <input type="number" id="equipamentoId" value="1" required min="1">
          </div>
          <div class="form-group">
            <label for="descricaoDefeito">Descrição do Defeito</label>
            <textarea id="descricaoDefeito" rows="3" required></textarea>
          </div>
          <button type="submit">Abrir OS</button>
        </form>
      </div>

      <div class="card">
        <h2>Ordens de Serviço Cadastradas</h2>
        <table>
          <thead>
            <tr>
              <th>ID</th>
              <th>Cliente</th>
              <th>Equipamento</th>
              <th>Defeito</th>
              <th>Status</th>
              <th>Ação</th>
            </tr>
          </thead>
          <tbody id="osTableBody"></tbody>
        </table>
      </div>
    </section>
  </main>

  <script src="js/app.js"></script>
</body>
</html>
