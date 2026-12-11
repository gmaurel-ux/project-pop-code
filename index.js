require("dotenv").config();
const express = require("express");
const path = require("path");
const mysql = require("mysql2/promise");
const languages = require("./languages");

const app = express();
const PORT = process.env.PORT || 3000;

app.use(express.json());
app.use("/assets/language", express.static(path.join(__dirname, "assets/language")));

const pool = mysql.createPool({
  host: process.env.DB_HOST || "localhost",
  user: process.env.DB_USER || "root",
  password: process.env.DB_PASSWORD || "",
  database: process.env.DB_NAME || "langages_game",
  waitForConnections: true,
  connectionLimit: 10,
});

app.get("/", (req, res) => {
  res.send("Serveur Express opérationnel !");
});

// ==================== API LANGAGES (source de vérité) ====================
app.get("/api/languages", (req, res) => {
  res.json(
    languages.map((lang) => ({
      name: lang.name,
      svgUrl: `/assets/language/${lang.svg}`,
    }))
  );
});

app.get("/api/languages/:name", (req, res) => {
  const lang = languages.find((l) => l.name.toLowerCase() === req.params.name.toLowerCase());
  if (!lang) {
    return res.status(404).json({ error: "Language not found" });
  }
  res.json({ name: lang.name, svgUrl: `/assets/language/${lang.svg}` });
});

// ==================== API ADMIN ====================

// GET /api/admin/parties - Liste toutes les parties avec infos joueur + filtres
app.get("/api/admin/parties", async (req, res) => {
  try {
    const { user_id, min_score, max_score, limit = 50, offset = 0 } = req.query;
    let sql = `
      SELECT p.partie_id, p.user_id, u.name AS joueur, p.score, p.nombre_erreur, p.temp, p.date_partie
      FROM partie p
      JOIN \`user\` u ON p.user_id = u.user_id
      WHERE 1=1
    `;
    const params = [];
    if (user_id) {
      sql += " AND p.user_id = ?";
      params.push(user_id);
    }
    if (min_score) {
      sql += " AND p.score >= ?";
      params.push(min_score);
    }
    if (max_score) {
      sql += " AND p.score <= ?";
      params.push(max_score);
    }
    sql += " ORDER BY p.date_partie DESC LIMIT ? OFFSET ?";
    params.push(parseInt(limit), parseInt(offset));

    const [rows] = await pool.execute(sql, params);
    res.json(rows);
  } catch (err) {
    res.status(500).json({ error: err.message });
  }
});

// GET /api/admin/parties/:id - Détail d'une partie
app.get("/api/admin/parties/:id", async (req, res) => {
  try {
    const [rows] = await pool.execute(
      `SELECT p.partie_id, p.user_id, u.name AS joueur, p.score, p.nombre_erreur, p.temp, p.date_partie
       FROM partie p
       JOIN \`user\` u ON p.user_id = u.user_id
       WHERE p.partie_id = ?`,
      [req.params.id]
    );
    if (rows.length === 0) return res.status(404).json({ error: "Partie non trouvée" });
    res.json(rows[0]);
  } catch (err) {
    res.status(500).json({ error: err.message });
  }
});

// GET /api/admin/users - Classement des joueurs avec stats
app.get("/api/admin/users", async (req, res) => {
  try {
    const [rows] = await pool.execute(`
      SELECT
        u.user_id,
        u.name,
        u.email,
        u.meilleur_score,
        u.meilleur_temps,
        u.created_at,
        COUNT(p.partie_id) AS nb_parties,
        MAX(p.score) AS dernier_score,
        MAX(p.date_partie) AS derniere_partie
      FROM \`user\` u
      LEFT JOIN partie p ON u.user_id = p.user_id
      GROUP BY u.user_id, u.name, u.email, u.meilleur_score, u.meilleur_temps, u.created_at
      ORDER BY u.meilleur_score DESC
    `);
    res.json(rows);
  } catch (err) {
    res.status(500).json({ error: err.message });
  }
});

// GET /api/admin/users/:id - Détail d'un utilisateur + ses parties
app.get("/api/admin/users/:id", async (req, res) => {
  try {
    const [userRows] = await pool.execute(
      "SELECT user_id, name, email, meilleur_score, meilleur_temps, created_at FROM \`user\` WHERE user_id = ?",
      [req.params.id]
    );
    if (userRows.length === 0) return res.status(404).json({ error: "Utilisateur non trouvé" });

    const [partieRows] = await pool.execute(
      "SELECT partie_id, score, nombre_erreur, temp, date_partie FROM partie WHERE user_id = ? ORDER BY date_partie DESC",
      [req.params.id]
    );

    res.json({ ...userRows[0], parties: partieRows });
  } catch (err) {
    res.status(500).json({ error: err.message });
  }
});

// GET /api/admin/admins - Liste des administrateurs
app.get("/api/admin/admins", async (req, res) => {
  try {
    const [rows] = await pool.execute(
      "SELECT admin_id, name, email, created_at FROM \`admin\` ORDER BY created_at DESC"
    );
    res.json(rows);
  } catch (err) {
    res.status(500).json({ error: err.message });
  }
});

// GET /api/admin/jeux - Liste des éditions de jeu
app.get("/api/admin/jeux", async (req, res) => {
  try {
    const [rows] = await pool.execute(`
      SELECT jeu_id, nom, slug, consigne, vies_initial, sauvegarde_locale, bouton_recommencer, created_at
      FROM jeu ORDER BY created_at DESC
    `);
    res.json(rows);
  } catch (err) {
    res.status(500).json({ error: err.message });
  }
});

// GET /api/admin/jeux/:id - Détail d'une édition avec ses références
app.get("/api/admin/jeux/:id", async (req, res) => {
  try {
    const [jeuRows] = await pool.execute(
      "SELECT * FROM jeu WHERE jeu_id = ?", [req.params.id]
    );
    if (jeuRows.length === 0) return res.status(404).json({ error: "Jeu non trouvé" });

    const [refRows] = await pool.execute(
      "SELECT ref_id, nom, alias, indice FROM jeu_reference WHERE jeu_id = ? ORDER BY ref_id", [req.params.id]
    );

    res.json({ ...jeuRows[0], references: refRows });
  } catch (err) {
    res.status(500).json({ error: err.message });
  }
});

// POST /api/admin/jeux - Créer une nouvelle édition de jeu
app.post("/api/admin/jeux", async (req, res) => {
  const conn = await pool.getConnection();
  try {
    await conn.beginTransaction();

    const { nom, slug, consigne, vies_initial, sauvegarde_locale, bouton_recommencer, references } = req.body;

    if (!nom || !slug) {
      return res.status(400).json({ error: "Nom et slug obligatoires" });
    }
    if (!Array.isArray(references) || references.length === 0) {
      return res.status(400).json({ error: "Au moins une référence requise" });
    }

    const [result] = await conn.execute(
      `INSERT INTO jeu (nom, slug, consigne, vies_initial, sauvegarde_locale, bouton_recommencer)
       VALUES (?, ?, ?, ?, ?, ?)`,
      [nom, slug, consigne || "", vies_initial || 3, sauvegarde_locale ? 1 : 0, bouton_recommencer ? 1 : 0]
    );

    const jeuId = result.insertId;

    for (const ref of references) {
      await conn.execute(
        `INSERT INTO jeu_reference (jeu_id, nom, alias, indice) VALUES (?, ?, ?, ?)`,
        [jeuId, ref.nom, ref.alias, ref.indice]
      );
    }

    await conn.commit();
    res.status(201).json({ jeu_id: jeuId, message: "Jeu créé avec succès" });

  } catch (err) {
    await conn.rollback();
    if (err.code === "ER_DUP_ENTRY") {
      return res.status(409).json({ error: "Ce slug existe déjà" });
    }
    res.status(500).json({ error: err.message });
  } finally {
    conn.release();
  }
});

// GET /api/admin/stats - Statistiques globales
app.get("/api/admin/stats", async (req, res) => {
  try {
    const [[{ total_parties }]] = await pool.execute("SELECT COUNT(*) AS total_parties FROM partie");
    const [[{ total_users }]] = await pool.execute("SELECT COUNT(*) AS total_users FROM \`user\`");
    const [[{ total_admins }]] = await pool.execute("SELECT COUNT(*) AS total_admins FROM \`admin\`");
    const [[{ avg_score }]] = await pool.execute("SELECT AVG(score) AS avg_score FROM partie");
    const [[{ max_score }]] = await pool.execute("SELECT MAX(score) AS max_score FROM partie");
    const [[{ avg_errors }]] = await pool.execute("SELECT AVG(nombre_erreur) AS avg_errors FROM partie");

    res.json({
      total_parties,
      total_users,
      total_admins,
      avg_score: Math.round(avg_score || 0),
      max_score,
      avg_errors: Math.round(avg_errors || 0),
    });
  } catch (err) {
    res.status(500).json({ error: err.message });
  }
});

// ==================== API DB STATUS ====================
app.get("/api/db/status", async (req, res) => {
  try {
    const [rows] = await pool.execute("SELECT COUNT(*) AS total FROM \`user\`");
    res.json({ connected: true, total_users: rows[0].total });
  } catch (err) {
    res.json({ connected: false, error: err.message });
  }
});

app.listen(PORT, () => {
  console.log(`Serveur démarré sur http://localhost:${PORT}`);
});