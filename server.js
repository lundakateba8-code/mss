const express = require('express');
const pool = require('./db');

const app = express();
app.use(express.json());

app.post('/prayer', async (req, res) => {
  const { requesterId, message } = req.body;

  await pool.query(
    'INSERT INTO PrayerRequest (requesterId, message, createdAt, isPastorRead) VALUES (?, ?, NOW(), false)',
    [requesterId, message]
  );

  res.send('OK');
});

app.get('/prayer', async (req, res) => {
  const [rows] = await pool.query('SELECT * FROM PrayerRequest');
  res.json(rows);
});

app.listen(3000, () => console.log('Server started'));