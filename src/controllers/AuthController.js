const bcrypt = require('bcryptjs');
const jwt = require('jsonwebtoken');

// Simulação inicial em memória antes da conexão definitiva com MySQL no Bloco 4
const usuariosMock = [
  {
    id: 1,
    nome: 'Samella Silva',
    email: 'samella@techos.com',
    senhaHash: bcrypt.hashSync('123456', 10),
    perfil: 'TECNICO'
  }
];

class AuthController {
  static async login(req, res) {
    const { email, senha } = req.body;

    if (!email || !senha) {
      return res.status(400).json({ erro: 'E-mail e senha são obrigatórios.' });
    }

    const usuario = usuariosMock.find((u) => u.email === email.trim().toLowerCase());
    if (!usuario) {
      return res.status(401).json({ erro: 'Credenciais inválidas.' });
    }

    const senhaValida = await bcrypt.compare(senha, usuario.senhaHash);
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
      usuario: { id: usuario.id, nome: usuario.nome, email: usuario.email, perfil: usuario.perfil }
    });
  }
}

module.exports = AuthController;
