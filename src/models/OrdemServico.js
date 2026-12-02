class OrdemServico {
  static STATUS_VALIDOS = ['ABERTA', 'EM_ANDAMENTO', 'CONCLUIDA'];

  constructor(id, clienteId, equipamentoId, descricaoDefeito, tecnicoId = null) {
    if (!clienteId || !equipamentoId) {
      throw new Error('Cliente e equipamento são obrigatórios.');
    }
    if (!descricaoDefeito || !descricaoDefeito.trim()) {
      throw new Error('Descrição do defeito é obrigatória.');
    }
    this.id = id;
    this.clienteId = clienteId;
    this.equipamentoId = equipamentoId;
    this.tecnicoId = tecnicoId;
    this.descricaoDefeito = descricaoDefeito.trim();
    this.status = 'ABERTA';
    this.valorServico = 0.0;
    this.dataAbertura = new Date();
  }

  alterarStatus(novoStatus) {
    if (!OrdemServico.STATUS_VALIDOS.includes(novoStatus)) {
      throw new Error('Status de Ordem de Serviço inválido.');
    }
    this.status = novoStatus;
  }
}

module.exports = OrdemServico;
