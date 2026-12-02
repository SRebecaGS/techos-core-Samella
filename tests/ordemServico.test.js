const test = require('node:test');
const assert = require('node:assert/strict');
const OrdemServico = require('../src/models/OrdemServico');
const OrdemServicoFactory = require('../src/patterns/OrdemServicoFactory');

test('Deve criar Ordem de Serviço com status inicial ABERTA', () => {
  const os = OrdemServicoFactory.criarOrdemServico({
    id: 1,
    clienteId: 10,
    equipamentoId: 20,
    descricaoDefeito: 'Não liga após queda de energia'
  });

  assert.equal(os.status, 'ABERTA');
  assert.equal(os.clienteId, 10);
});

test('Deve lançar erro ao tentar alterar para status inválido', () => {
  const os = new OrdemServico(1, 10, 20, 'Tela piscando');
  assert.throws(() => os.alterarStatus('CANCELADA_INVALIDA'), /Status de Ordem de Serviço inválido/);
});
