const express = require("express");
const languages = require("./languages");

const app = express();

// chercher tout
app.get("/langages", (requete, reponse) => {
  reponse.json(languages);
});

// chercher par noom
app.get("/langages/:nom", (requete, reponse) => {
  const nomCherche = requete.params.nom.toLowerCase();

  const langage = languages.find((l) => l.name.toLowerCase() === nomCherche);

  if (!langage) {
    reponse.status(404).send("Langage introuvable");
  } else {
    reponse.json(langage);
  }
});

// ajouter
app.post("/langages/:nom", (requete, reponse) => {
  const nom = requete.params.nom;

  const existeDeja = languages.find(
    (l) => l.name.toLowerCase() === nom.toLowerCase(),
  );

  if (existeDeja) {
    reponse.status(409).send("Ce langage existe déjà");
  } else {
    languages.push({ name: nom, svg: nom + ".svg" });
    reponse.status(201).send("Langage ajouté");
  }
});

// modifier
app.put("/langages/:ancienNom/:nouveauNom", (requete, reponse) => {
  const nomCherche = requete.params.ancienNom.toLowerCase();

  const langage = languages.find((l) => l.name.toLowerCase() === nomCherche);

  if (!langage) {
    reponse.status(404).send("Langage introuvable");
  } else {
    langage.name = requete.params.nouveauNom;
    reponse.send("Langage modifié");
  }
});

// suprimer
app.delete("/langages/:nom", (requete, reponse) => {
  const nomCherche = requete.params.nom.toLowerCase();

  const position = languages.findIndex(
    (l) => l.name.toLowerCase() === nomCherche,
  );

  if (position === -1) {
    reponse.status(404).send("Langage introuvable");
  } else {
    languages.splice(position, 1);
    reponse.send("Langage supprimé");
  }
});

app.listen(3000, () => console.log("Serveur sur http://localhost:3000"));
