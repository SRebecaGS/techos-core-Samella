const API = 'api.php';

const loginSection = document.getElementById('loginSection');
const appSection = document.getElementById('appSection');
const btnLogout = document.getElementById('btnLogout');
const loginForm = document.getElementById('loginForm');
const loginMsg = document.getElementById('loginMsg');
const osForm = document.getElementById('osForm');
const osTableBody = document.getElementById('osTableBody');

async function verificarSessao() {
  const res = await fetch(`${API}?rota=sessao`);
  const data = await res.json();

  if (data.autenticado) {
    loginSection.classList.add('hidden');
    appSection.classList.remove('hidden');
    btnLogout.classList.remove('hidden');
    carregarOrdens();
  } else {
    loginSection.classList.remove('hidden');
    appSection.classList.add('hidden');
    btnLogout.classList.add('hidden');
  }
}

loginForm.addEventListener('submit', async (e) => {
  e.preventDefault();
  loginMsg.textContent = '';

  const email = document.getElementById('email').value;
  const senha = document.getElementById('senha').value;

  const res = await fetch(`${API}?rota=login`, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ email, senha })
  });

  const data = await res.json();
  if (!res.ok) {
    loginMsg.textContent = data.erro || 'Falha no login.';
    return;
  }

  verificarSessao();
});

btnLogout.addEventListener('click', async () => {
  await fetch(`${API}?rota=logout`, { method: 'POST' });
  verificarSessao();
});

async function carregarOrdens() {
  const res = await fetch(`${API}?rota=ordens`);
  if (!res.ok) {
    verificarSessao();
    return;
  }

  const ordens = await res.json();
  osTableBody.innerHTML = ordens
    .map(
      (os) => `
      <tr>
        <td>#${os.id}</td>
        <td>${os.cliente_nome || os.cliente_id}</td>
        <td>${os.equipamento_modelo || os.equipamento_id}</td>
        <td>${os.descricao_defeito}</td>
        <td>${os.status}</td>
        <td>
          ${os.status !== 'CONCLUIDA'
            ? `<button type="button" onclick="concluirOS(${os.id})">Concluir</button>`
            : 'Finalizada'}
        </td>
      </tr>`
    )
    .join('');
}

async function concluirOS(id) {
  const res = await fetch(`${API}?rota=ordens_status&id=${id}`, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ status: 'CONCLUIDA', valorServico: 120.0 })
  });
  if (res.ok) {
    carregarOrdens();
  }
}

osForm.addEventListener('submit', async (e) => {
  e.preventDefault();

  const payload = {
    clienteId: Number(document.getElementById('clienteId').value),
    equipamentoId: Number(document.getElementById('equipamentoId').value),
    descricaoDefeito: document.getElementById('descricaoDefeito').value
  };

  const res = await fetch(`${API}?rota=ordens`, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(payload)
  });

  if (res.ok) {
    osForm.reset();
    document.getElementById('clienteId').value = 1;
    document.getElementById('equipamentoId').value = 1;
    carregarOrdens();
  }
});

verificarSessao();
