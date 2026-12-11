<?php require 'connexion.php'; ?>

<script>
const langages = <?= json_encode($langages,) ?>;
</script>

<dialog id="reponse">
<form id="formReponse">
<input id="inputLang" type="text">

<p>TAPE UN NOM DE LANGAGE DE PROGRAMMATION</p>
</form>
</dialog>

<dialog id="recompense">
<img id="imgLang" src="" alt="">
<h2 id="nomLang"></h2>
<p id="descriptionLang"></p>

<button id="fermerRecompense">CONTINUER</button>
</dialog>

<dialog id="dialog" class="bColor1 border2 borderR bord">

<main class="DFcolum1">

<section class="DFrow1 DFrowSpaceBetween space">
<div class="DFcolum1">
<p class="color5 marg0 font2">
FIN DE PARTIE. PLUS DE VIES
</p>

<h2 class="color4 marg0 font1">
Recommencer la partie ?
</h2>
</div>

<button class="buttonX" id="buttonX">
X
</button>
</section>

<section class="DFrow1 DFrowSpaceBetween space">

<div class="bColor2 border1 borderR DFcolum1 stat">
<p class="color4 font2">SCORE FINAL</p>
<h2 class="color2 font1" id="scoreFinal">0/27</h2>
</div>

<div class="bColor2 border1 borderR DFcolum1 stat">
<p class="color4 font2">VIES</p>
<h2 class="color5 font1" id="viesFinal">3</h2>
</div>

<div class="bColor2 border1 borderR DFcolum1 stat">
<p class="color4 font2">DURÉE</p>
<h2 class="color4 font1" id="dureeFinal">0s</h2>
</div>

</section>

<section class="DFrow1 DFrowEnd space">
<button class="button1" id="menu">
MENU PRINCIPAL
</button>

<button class="button2" id="recommencer">
RECOMMENCER LA PARTIE
</button>
</section>

</main>
</dialog>

<script src="jeu.js"></script>