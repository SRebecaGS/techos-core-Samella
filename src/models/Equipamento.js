class Equipamento {
  constructor(id, clienteId, modelo, numeroSerie) {
    if (!clienteId) {
      throw new Error('Cliente vinculado é obrigatório.');
    }
    if (!modelo || !modelo.trim()) {
      throw new Error('Modelo do equipamento é obrigatório.');
    }
    this.id = id;
    this.clienteId = clienteId;
    this.modelo = modelo.trim();
    this.numeroSerie = numeroSerie ? numeroSerie.trim() : null;
  }
}

module.exports = Equipamento;
