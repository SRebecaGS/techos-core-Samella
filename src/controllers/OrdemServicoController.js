const OrdemServicoFactory = require('../patterns/OrdemServicoFactory');

const ordensServico = [];
let proximoId = 1;

class OrdemServicoController {
  static listar(req, res) {
    const { status } = req.query;
    if (status) {
      const filtradas = ordensServico.filter((os) => os.status === status.toUpperCase());
      return res.status(200).json(filtradas);
    }
    return res.status(200).json(ordensServico);
  }

  static criar(req, res) {
    try {
      const { clienteId, equipamentoId, descricaoDefeito, tecnicoId } = req.body;
      const novaOS = OrdemServicoFactory.criarOrdemServico({
        id: proximoId++,
        clienteId,
        equipamentoId,
        descricaoDefeito,
        tecnicoId
      });
      ordensServico.push(novaOS);
      return res.status(201).json(novaOS);
    } catch (erro) {
      return res.status(400).json({ erro: erro.message });
    }
  }

  static atualizarStatus(req, res) {
    const id = Number(req.params.id);
    const { status } = req.body;
    const os = ordensServico.find((item) => item.id === id);

    if (!os) {
      return res.status(404).json({ erro: 'Ordem de Serviço não encontrada.' });
    }

    try {
      os.alterarStatus(status);
      return res.status(200).json(os);
    } catch (erro) {
      return res.status(400).json({ erro: erro.message });
    }
  }
}

module.exports = OrdemServicoController;
