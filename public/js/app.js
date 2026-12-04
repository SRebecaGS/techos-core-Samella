const API = 'api.php';

const loginSection = document.getElementById('loginSection');
const appSection = document.getElementById('appSection');
const btnLogout = document.getElementById('btnLogout');
const usuarioInfo = document.getElementById('usuarioInfo');

const loginForm = document.getElementById('loginForm');
const loginMsg = document.getElementById('loginMsg');

const clienteForm = document.getElementById('clienteForm');
const clienteMsg = document.getElementById('clienteMsg');
const equipClienteSelect = document.getElementById('equipClienteSelect');
const osClienteSelect = document.getElementById('clienteId');
const clientesTableBody = document.getElementById('clientesTableBody');

const equipamentoForm = document.getElementById('equipamentoForm');
const equipamentoMsg = document.getElementById('equipamentoMsg');
const osEquipSelect = document.getElementById('equipamentoId');
const equipamentosTableBody = document.getElementById('equipamentosTableBody');

const osForm = document.getElementById('osForm');
const osMsg = document.getElementById('osMsg');
const listaOsMsg = document.getElementById('listaOsMsg');
const osTableBody = document.getElementById('osTableBody');

let clientesCache = [];
let equipamentosCache = [];

function mostrarFeedback(el, texto, ok = true) {
  el.textContent = texto;
  el.className = ok ? 'msg-ok' : 'msg-erro';
}

async function verificarSessao() {
  const res = await fetch(`${API}?rota=sessao`);
  const data = await res.json();

  if (data.autenticado) {
    loginSection.classList.add('hidden');
    appSection.classList.remove('hidden');
    btnLogout.classList.remove('hidden');
    usuarioInfo.textContent = `Logado como: ${data.usuario.nome} (${data.usuario.perfil})`;
    await carregarDadosPainel();
  } else {
    loginSection.classList.remove('hidden');
    appSection.classList.add('hidden');
    btnLogout.classList.add('hidden');
    usuarioInfo.textContent = '';
  }
}

async function carregarDadosPainel() {
  await Promise.all([carregarClientes(), carregarEquipamentos()]);
  await carregarOrdens();
}

function renderizarClientes() {
  if (!Array.isArray(clientesCache) || clientesCache.length === 0) {
    clientesTableBody.innerHTML = '<tr><td colspan="5">Nenhum cliente cadastrado.</td></tr>';
    return;
  }

  clientesTableBody.innerHTML = clientesCache.map((c) => `
    <tr>
      <td>#${c.id}</td>
      <td>${c.nome}</td>
      <td>${c.telefone || '-'}</td>
      <td>${c.documento || '-'}</td>
      <td>${c.endereco || '-'}</td>
    </tr>
  `).join('');
}

function renderizarEquipamentos() {
  if (!Array.isArray(equipamentosCache) || equipamentosCache.length === 0) {
    equipamentosTableBody.innerHTML = '<tr><td colspan="5">Nenhum equipamento cadastrado.</td></tr>';
    return;
  }

  equipamentosTableBody.innerHTML = equipamentosCache.map((e) => `
    <tr>
      <td>#${e.id}</td>
      <td>${e.cliente_nome || 'Cliente #' + e.cliente_id}</td>
      <td>${e.modelo}</td>
      <td>${e.numero_serie || '-'}</td>
      <td>${e.observacoes || '-'}</td>
    </tr>
  `).join('');
}

async function carregarClientes() {
  const res = await fetch(`${API}?rota=clientes`);
  if (!res.ok) return;
  clientesCache = await res.json();

  const options = clientesCache.length
    ? clientesCache.map((c) => `<option value="${c.id}">#${c.id} — ${c.nome}</option>`).join('')
    : '<option value="">Nenhum cliente cadastrado</option>';

  equipClienteSelect.innerHTML = options;
  osClienteSelect.innerHTML = options;
  renderizarClientes();
}

async function carregarEquipamentos() {
  const res = await fetch(`${API}?rota=equipamentos`);
  if (!res.ok) return;
  equipamentosCache = await res.json();

  const options = equipamentosCache.length
    ? equipamentosCache.map((e) => `<option value="${e.id}">#${e.id} — ${e.modelo} (${e.cliente_nome || 'Cliente #' + e.cliente_id})</option>`).join('')
    : '<option value="">Nenhum equipamento cadastrado</option>';

  osEquipSelect.innerHTML = options;
  renderizarEquipamentos();
}

loginForm.addEventListener('submit', async (e) => {
  e.preventDefault();
  loginMsg.textContent = '';

  const res = await fetch(`${API}?rota=login`, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({
      email: document.getElementById('email').value,
      senha: document.getElementById('senha').value
    })
  });

  const data = await res.json();
  if (!res.ok) {
    mostrarFeedback(loginMsg, data.erro || 'Falha no login.', false);
    return;
  }

  verificarSessao();
});

btnLogout.addEventListener('click', async () => {
  await fetch(`${API}?rota=logout`, { method: 'POST' });
  verificarSessao();
});

clienteForm.addEventListener('submit', async (e) => {
  e.preventDefault();
  clienteMsg.textContent = '';

  const res = await fetch(`${API}?rota=clientes`, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({
      nome: document.getElementById('clienteNome').value,
      telefone: document.getElementById('clienteTelefone').value,
      documento: document.getElementById('clienteDocumento').value,
      endereco: document.getElementById('clienteEndereco').value
    })
  });

  const data = await res.json();
  if (!res.ok) {
    mostrarFeedback(clienteMsg, data.erro || 'Erro ao cadastrar cliente.', false);
    return;
  }

  mostrarFeedback(clienteMsg, data.mensagem || 'Cliente cadastrado!', true);
  clienteForm.reset();
  await carregarClientes();
  if (data.id) {
    equipClienteSelect.value = String(data.id);
    osClienteSelect.value = String(data.id);
  }
});

equipamentoForm.addEventListener('submit', async (e) => {
  e.preventDefault();
  equipamentoMsg.textContent = '';

  const res = await fetch(`${API}?rota=equipamentos`, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({
      clienteId: Number(equipClienteSelect.value),
      modelo: document.getElementById('equipModelo').value,
      numeroSerie: document.getElementById('equipSerie').value,
      observacoes: document.getElementById('equipObs').value
    })
  });

  const data = await res.json();
  if (!res.ok) {
    mostrarFeedback(equipamentoMsg, data.erro || 'Erro ao cadastrar equipamento.', false);
    return;
  }

  mostrarFeedback(equipamentoMsg, data.mensagem || 'Equipamento cadastrado!', true);
  equipamentoForm.reset();
  if (equipClienteSelect.options.length > 0 && osClienteSelect.value) {
    equipClienteSelect.value = osClienteSelect.value;
  }
  await carregarEquipamentos();
  if (data.id) {
    osEquipSelect.value = String(data.id);
  }
});

osForm.addEventListener('submit', async (e) => {
  e.preventDefault();
  osMsg.textContent = '';

  const res = await fetch(`${API}?rota=ordens`, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({
      clienteId: Number(osClienteSelect.value),
      equipamentoId: Number(osEquipSelect.value),
      descricaoDefeito: document.getElementById('descricaoDefeito').value
    })
  });

  const data = await res.json();
  if (!res.ok) {
    mostrarFeedback(osMsg, data.erro || 'Erro ao abrir OS.', false);
    return;
  }

  mostrarFeedback(osMsg, data.mensagem || 'OS salva no banco!', true);
  document.getElementById('descricaoDefeito').value = '';
  await carregarOrdens();
});

async function carregarOrdens() {
  const res = await fetch(`${API}?rota=ordens`);
  if (!res.ok) {
    verificarSessao();
    return;
  }

  const ordens = await res.json();
  if (!Array.isArray(ordens) || ordens.length === 0) {
    osTableBody.innerHTML = '<tr><td colspan="7">Nenhuma ordem de serviço cadastrada.</td></tr>';
    return;
  }

  osTableBody.innerHTML = ordens.map((os) => {
    const valorAtual = Number(os.valor_servico ?? 0).toFixed(2);
    return `
      <tr>
        <td>#${os.id}</td>
        <td>${os.cliente_nome || os.cliente_id}</td>
        <td>${os.equipamento_modelo || os.equipamento_id}</td>
        <td>${os.descricao_defeito}</td>
        <td>
          <input type="number" id="preco-${os.id}" step="0.01" min="0" value="${valorAtual}" style="width: 105px; padding: 6px;">
        </td>
        <td>
          <select id="status-${os.id}" style="width: 150px; padding: 6px;">
            <option value="ABERTA" ${os.status === 'ABERTA' ? 'selected' : ''}>ABERTA</option>
            <option value="EM_ANDAMENTO" ${os.status === 'EM_ANDAMENTO' ? 'selected' : ''}>EM_ANDAMENTO</option>
            <option value="CONCLUIDA" ${os.status === 'CONCLUIDA' ? 'selected' : ''}>CONCLUIDA</option>
          </select>
        </td>
        <td>
          <button class="btn-small" type="button" onclick="salvarOS(${os.id})">Atualizar</button>
        </td>
      </tr>
    `;
  }).join('');
}

async function salvarOS(id) {
  listaOsMsg.textContent = '';
  const statusSelecionado = document.getElementById(`status-${id}`).value;
  const precoDigitado = Number(document.getElementById(`preco-${id}`).value || 0);

  const res = await fetch(`${API}?rota=ordens_status&id=${id}`, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({
      status: statusSelecionado,
      valorServico: precoDigitado
    })
  });

  const data = await res.json();
  if (!res.ok) {
    mostrarFeedback(listaOsMsg, data.erro || 'Erro ao atualizar OS.', false);
    return;
  }

  mostrarFeedback(listaOsMsg, `OS #${id} atualizada (${statusSelecionado} — R$ ${precoDigitado.toFixed(2)}).`, true);
  await carregarOrdens();
}

verificarSessao();