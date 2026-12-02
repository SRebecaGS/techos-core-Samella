const Usuario = require('./Usuario');

class Atendente extends Usuario {
  constructor(nome, email, senhaHash, setor = 'ATENDIMENTO') {
    super(nome, email, senhaHash, 'ATENDENTE');
    this.setor = setor;
  }

  obterPermissoes() {
    return ['CADASTRAR_CLIENTE', 'CADASTRAR_EQUIPAMENTO', 'ABRIR_OS', 'VISUALIZAR_OS'];
  }
}

module.exports = Atendente;
