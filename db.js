const mysql = require('mysql2/promise');

const pool = mysql.createPool({
  host: 'TON_IP',
  user: 'root',
  password: 'TON_PASSWORD',
  database: 'TON_DATABASE',
});

module.exports = pool;