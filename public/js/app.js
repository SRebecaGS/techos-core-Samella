const API_URL = '/api';

const loginSection = document.getElementById('loginSection');
const appSection = document.getElementById('appSection');
const btnLogout = document.getElementById('btnLogout');
const loginForm = document.getElementById('loginForm');
const loginMsg = document.getElementById('loginMsg');
const osForm = document.getElementById('osForm');
const osTableBody = document.getElementById('osTableBody');

function atualizarTela() {
  const token = localStorage.getItem('techos_token');
  if (token) {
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

  const res = await fetch(`${API_URL}/auth/login`, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ email, senha })
  });

  const data = await res.json();
  if (!res.ok) {
    loginMsg.textContent = data.erro || 'Falha no login.';
    return;
  }

  localStorage.setItem('techos_token', data.token);
  atualizarTela();
});

btnLogout.addEventListener('click', () => {
  localStorage.removeItem('techos_token');
  atualizarTela();
});

async function carregarOrdens() {
  const token = localStorage.getItem('techos_token');
  const res = await fetch(`${API_URL}/ordens`, {
    headers: { Authorization: `Bearer ${token}` }
  });

  if (res.status === 401 || res.status === 403) {
    localStorage.removeItem('techos_token');
    atualizarTela();
    return;
  }

  const ordens = await res.json();
  osTableBody.innerHTML = ordens
    .map(
      (os) => `
      <tr>
        <td>#${os.id}</td>
<<<<<<< HEAD
        <td>${os.cliente_nome || os.cliente_id}</td>
        <td>${os.equipamento_modelo || os.equipamento_id}</td>
        <td>${os.descricao_defeito}</td>
=======
        <td>${os.clienteId}</td>
        <td>${os.equipamentoId}</td>
        <td>${os.descricaoDefeito}</td>
>>>>>>> feature/api-rest-frontend
        <td>${os.status}</td>
      </tr>`
    )
    .join('');
}

osForm.addEventListener('submit', async (e) => {
  e.preventDefault();
  const token = localStorage.getItem('techos_token');

  const payload = {
    clienteId: Number(document.getElementById('clienteId').value),
    equipamentoId: Number(document.getElementById('equipamentoId').value),
    descricaoDefeito: document.getElementById('descricaoDefeito').value
  };

  const res = await fetch(`${API_URL}/ordens`, {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      Authorization: `Bearer ${token}`
    },
    body: JSON.stringify(payload)
  });

  if (res.ok) {
    osForm.reset();
    carregarOrdens();
  }
});

atualizarTela();
