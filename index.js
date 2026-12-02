require('dotenv').config();
const express = require('express');
const path = require('path');
const languages = require('./languages');

const app = express();
const PORT = process.env.PORT || 3000;

app.use(express.json());
app.use('/assets/language', express.static(path.join(__dirname, 'assets/language')));

app.get('/', (req, res) => {
  res.send('Serveur Express opérationnel !');
});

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
  res.json({
    name: lang.name,
    svgUrl: `/assets/language/${lang.svg}`
  });
});

app.listen(PORT, () => {
  console.log(`Serveur démarré sur http://localhost:${PORT}`);
});
