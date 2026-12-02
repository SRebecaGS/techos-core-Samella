const bcrypt = require('bcryptjs');
const jwt = require('jsonwebtoken');
const pool = require('../config/db');

class AuthController {
  static async login(req, res) {
    try {
      const { email, senha } = req.body;

      if (!email || !senha) {
        return res.status(400).json({ erro: 'E-mail e senha são obrigatórios.' });
      }

      const [rows] = await pool.execute(
        'SELECT id, nome, email, senha_hash, perfil FROM usuarios WHERE email = ? LIMIT 1',
        [email.trim().toLowerCase()]
      );

      if (rows.length === 0) {
        return res.status(401).json({ erro: 'Credenciais inválidas.' });
      }

      const usuario = rows[0];
      const senhaValida = await bcrypt.compare(senha, usuario.senha_hash);
      if (!senhaValida) {
        return res.status(401).json({ erro: 'Credenciais inválidas.' });
      }

      const token = jwt.sign(
        { id: usuario.id, nome: usuario.nome, perfil: usuario.perfil },
        process.env.JWT_SECRET || 'chave_dev_techos',
        { expiresIn: '8h' }
      );

      return res.status(200).json({
        mensagem: 'Login realizado com sucesso.',
        token,
        usuario: {
          id: usuario.id,
          nome: usuario.nome,
          email: usuario.email,
          perfil: usuario.perfil
        }
      });
    } catch (erro) {
      return res.status(500).json({ erro: 'Erro ao autenticar usuário.', detalhe: erro.message });
    }
  }
}

module.exports = AuthController;
