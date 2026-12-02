const OrdemServico = require('../models/OrdemServico');

class OrdemServicoFactory {
  static criarOrdemServico({ id = null, clienteId, equipamentoId, descricaoDefeito, tecnicoId = null }) {
    return new OrdemServico(id, clienteId, equipamentoId, descricaoDefeito, tecnicoId);
  }
}

module.exports = OrdemServicoFactory;
