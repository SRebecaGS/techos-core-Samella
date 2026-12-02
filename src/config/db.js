const mysql = require('mysql2/promise');
const DatabaseSingleton = require('../patterns/DatabaseSingleton');

const config = new DatabaseSingleton().obterConfiguracao();

const pool = mysql.createPool({
  host: config.host,
  port: config.port,
  user: config.user,
  password: config.password,
  database: config.database,
  waitForConnections: true,
  connectionLimit: 10,
  queueLimit: 0
});

module.exports = pool;
