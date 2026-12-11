let scale = 1;

        panning = false,
        pointX = 0,
        pointY = 0,
        start = { x: 0, y: 0 },
        zoom = document.getElementById("zoom");

      function setTransform() {
        zoom.style.transform = "translate(" + pointX + "px, " + pointY + "px) scale(" + scale + ")";
      }

      zoom.onmousedown = function (e) {
        e.preventDefault();
        start = { x: e.clientX - pointX, y: e.clientY - pointY };
        panning = true;
      }

      zoom.onmouseup = function (e) {
        panning = false;
      }

      zoom.onmousemove = function (e) {
        e.preventDefault();
        if (!panning) {
          return;
        }
        pointX = (e.clientX - start.x);
        pointY = (e.clientY - start.y);
        setTransform();
      }

      zoom.onwheel = function (e) {
        e.preventDefault();
        var xs = (e.clientX - pointX) / scale,
          ys = (e.clientY - pointY) / scale,
          delta = (e.wheelDelta ? e.wheelDelta : -e.deltaY);
        (delta > 0) ? (scale *= 1.2) : (scale /= 1.2);
        pointX = e.clientX - xs * scale;
        pointY = e.clientY - ys * scale;

        setTransform();
      }



const recompense = document.querySelector("#recompense");
const reponse = document.querySelector("#reponse");
const dialog = document.querySelector("#dialog");
const inputLang = document.querySelector("#inputLang");
const imgLang = document.querySelector("#imgLang");
const nomLang = document.querySelector("#nomLang");
const descriptionLang = document.querySelector("#descriptionLang");

let live = 3;
let points = 0;
let langagesTrouves = [];
let debutPartie = Date.now();
let jeuTermine = false;

document.addEventListener("mousedown", (event) => {

if (event.button !== 0 || jeuTermine) return
if (
recompense.open || dialog.open
) return;

if (reponse.open) {
reponse.close();
} else {
reponse.showModal();
inputLang.focus();
}});

document.querySelector("#formReponse").addEventListener(
"submit",
(event) => {
event.preventDefault();
verifierReponse();
});

function verifierReponse() {
if (jeuTermine || !reponse.open) return;
const valeur = inputLang.value.trim().toLowerCase();
if (valeur === "") return;
const langage = langages.find(lang =>
lang.Nom.trim().toLowerCase() === valeur
);

if (!langage) {
live--;
inputLang.value = "";
if (live <= 0) {
terminerPartie();
}

return;
}

if (langagesTrouves.includes(langage.Nom)) {
inputLang.value = "";
return;
}

points++;

langagesTrouves.push(langage.Nom);

imgLang.src = langage.Img;
nomLang.textContent = langage.Nom;
descriptionLang.textContent = langage.Description;

inputLang.value = "";
reponse.close();
recompense.showModal();

if (points >= 27) {
jeuTermine = true;
}}

document.querySelector("#fermerRecompense").addEventListener(
"click",
() => {

recompense.close();

if (points >= 27) {
terminerPartie();
}});

function terminerPartie() {

jeuTermine = true;
reponse.close();
recompense.close();

const duree = Math.floor(
(Date.now() - debutPartie) / 1000
);

document.querySelector("#scoreFinal").textContent =
points + "/27";

document.querySelector("#viesFinal").textContent =
live;

document.querySelector("#dureeFinal").textContent =
duree;

dialog.showModal();
}

document.querySelector("#buttonX").addEventListener(
"click",
() => {
dialog.close();
});

document.querySelector("#recommencer").addEventListener(
"click",
() => {
location.reload();
});


