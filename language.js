const express = require('express');
const mysql = require('mysql2/promise');

const app = express();
app.use(express.json());

const connexion = mysql.createPool({
    host: 'localhost',
    user: 'root',
    password: '',
    database: 'langages_game'
});

app.get('/langages', async (requete, reponse) => {
    const resultat = await connexion.execute("SELECT * FROM language ORDER BY name");
    const lignes = resultat[0];
    reponse.json(lignes);
});

app.get('/langages/:id', async (requete, reponse) => {
    const resultat = await connexion.execute(
        "SELECT * FROM language WHERE language_id = ?",
        [requete.params.id]
    );
    const lignes = resultat[0];
    reponse.json(lignes[0]);
});

app.post('/langages', async (requete, reponse) => {
    await connexion.execute(
        "INSERT INTO language (name) VALUES (?)",
        [requete.body.nom]
    );
    reponse.send("Langage ajouté");
});

app.put('/langages/:id', async (requete, reponse) => {
    await connexion.execute(
        "UPDATE language SET name = ? WHERE language_id = ?",
        [requete.body.nom, requete.params.id]
    );
    reponse.send("Langage modifié");
});

app.delete('/langages/:id', async (requete, reponse) => {
    await connexion.execute(
        "DELETE FROM language WHERE language_id = ?",
        [requete.params.id]
    );
    reponse.send("Langage supprimé");
});

app.listen(3000, () => console.log("Serveur sur http://localhost:3000"));