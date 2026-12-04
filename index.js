require('dotenv').config();
const express = require('express');
const path = require('path');
const mysql = require('mysql2/promise');
const languages = require('./languages');

const app = express();
const PORT = process.env.PORT || 3000;

app.use(express.json());
app.use('/assets/language', express.static(path.join(__dirname, 'assets/language')));

const pool = mysql.createPool({
  host: process.env.DB_HOST || 'localhost',
  user: process.env.DB_USER || 'root',
  password: process.env.DB_PASSWORD || '',
  database: process.env.DB_NAME || 'langages_game',
  waitForConnections: true,
  connectionLimit: 10,
});

app.get('/', (req, res) => {
  res.send('Serveur Express opérationnel !');
});

// Source de vérité : liste des langages + SVG (utilisée par le PHP pour l'injection SQL)
app.get('/api/languages', (req, res) => {
  res.json(languages.map(lang => ({
    name: lang.name,
    svgUrl: `/assets/language/${lang.svg}`
  })));
});

app.get('/api/languages/:name', (req, res) => {
  const lang = languages.find(l => l.name === req.params.name);
  if (!lang) {
    return res.status(404).json({ error: 'Language not found' });
  }
  res.json({ name: lang.name, svgUrl: `/assets/language/${lang.svg}` });
});

// Vérifie l'état de la table SQL `language`
app.get('/api/db/status', async (req, res) => {
  try {
    const [rows] = await pool.execute('SELECT COUNT(*) AS total FROM language');
    res.json({ connected: true, total: rows[0].total });
  } catch (err) {
    res.json({ connected: false, error: err.message });
  }
});

// Liste le contenu réel de la table SQL `language`
app.get('/api/db/languages', async (req, res) => {
  try {
    const [rows] = await pool.execute('SELECT language_id, name FROM language ORDER BY name');
    res.json(rows);
  } catch (err) {
    res.status(500).json({ error: err.message });
  }
});

app.listen(PORT, () => {
  console.log(`Serveur démarré sur http://localhost:${PORT}`);
});