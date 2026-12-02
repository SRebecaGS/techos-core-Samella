const Usuario = require('./Usuario');

class Tecnico extends Usuario {
  constructor(nome, email, senhaHash, especialidade) {
    super(nome, email, senhaHash, 'TECNICO');
    this.especialidade = especialidade;
  }

  obterPermissoes() {
    return ['VISUALIZAR_OS', 'ATUALIZAR_STATUS_OS', 'FINALIZAR_OS'];
  }
}

module.exports = Tecnico;
