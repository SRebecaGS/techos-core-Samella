const pool = require('../config/db');

class OrdemServicoDbController {
  static async listar(req, res) {
    try {
      const { status } = req.query;
      let sql = `
        SELECT os.id, os.cliente_id, c.nome AS cliente_nome,
               os.equipamento_id, e.modelo AS equipamento_modelo,
               os.tecnico_id, os.descricao_defeito, os.status,
               os.valor_servico, os.data_abertura, os.data_conclusao
        FROM ordens_servico os
        JOIN clientes c ON c.id = os.cliente_id
        JOIN equipamentos e ON e.id = os.equipamento_id
      `;
      const params = [];

      if (status) {
        sql += ' WHERE os.status = ?';
        params.push(status.toUpperCase());
      }

      sql += ' ORDER BY os.id DESC';

      const [rows] = await pool.execute(sql, params);
      return res.status(200).json(rows);
    } catch (erro) {
      return res.status(500).json({ erro: 'Erro ao listar ordens de serviço.', detalhe: erro.message });
    }
  }

  static async criar(req, res) {
    try {
      const { clienteId, equipamentoId, descricaoDefeito, tecnicoId = null } = req.body;

      if (!clienteId || !equipamentoId || !descricaoDefeito || !descricaoDefeito.trim()) {
        return res.status(400).json({ erro: 'clienteId, equipamentoId e descricaoDefeito são obrigatórios.' });
      }

      const [result] = await pool.execute(
        `INSERT INTO ordens_servico (cliente_id, equipamento_id, tecnico_id, descricao_defeito, status)
         VALUES (?, ?, ?, ?, 'ABERTA')`,
        [Number(clienteId), Number(equipamentoId), tecnicoId ? Number(tecnicoId) : null, descricaoDefeito.trim()]
      );

      const [criada] = await pool.execute('SELECT * FROM ordens_servico WHERE id = ?', [result.insertId]);
      return res.status(201).json(criada[0]);
    } catch (erro) {
      return res.status(400).json({ erro: 'Não foi possível criar a Ordem de Serviço.', detalhe: erro.message });
    }
  }

  static async atualizarStatus(req, res) {
    const id = Number(req.params.id);
    const { status, valorServico } = req.body;
    const statusValidos = ['ABERTA', 'EM_ANDAMENTO', 'CONCLUIDA'];

    if (!statusValidos.includes(status)) {
      return res.status(400).json({ erro: 'Status inválido. Use ABERTA, EM_ANDAMENTO ou CONCLUIDA.' });
    }

    const conn = await pool.getConnection();
    try {
      await conn.beginTransaction();

      const [atual] = await conn.execute('SELECT id, status FROM ordens_servico WHERE id = ? FOR UPDATE', [id]);
      if (atual.length === 0) {
        await conn.rollback();
        return res.status(404).json({ erro: 'Ordem de Serviço não encontrada.' });
      }

      const dataConclusao = status === 'CONCLUIDA' ? new Date() : null;
      const valorFinal = valorServico !== undefined ? Number(valorServico) : 0.0;

      await conn.execute(
        `UPDATE ordens_servico
         SET status = ?, valor_servico = ?, data_conclusao = ?
         WHERE id = ?`,
        [status, valorFinal, dataConclusao, id]
      );

      await conn.commit();

      const [atualizada] = await conn.execute('SELECT * FROM ordens_servico WHERE id = ?', [id]);
      return res.status(200).json(atualizada[0]);
    } catch (erro) {
      await conn.rollback();
      return res.status(500).json({ erro: 'Erro ao atualizar status da OS.', detalhe: erro.message });
    } finally {
      conn.release();
    }
  }
}

module.exports = OrdemServicoDbController;
