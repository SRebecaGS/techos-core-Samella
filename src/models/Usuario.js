class Usuario {
  #senhaHash;

  constructor(nome, email, senhaHash, perfil = 'TECNICO') {
    if (!nome || !nome.trim()) {
      throw new Error('Nome é obrigatório.');
    }
    if (!email || !email.includes('@')) {
      throw new Error('E-mail inválido.');
    }
    this.nome = nome.trim();
    this.email = email.trim().toLowerCase();
    this.#senhaHash = senhaHash;
    this.perfil = perfil;
  }

  getSenhaHash() {
    return this.#senhaHash;
  }

  obterPermissoes() {
    return ['VISUALIZAR_OS'];
  }
}

module.exports = Usuario;
