<?php
try {
$base = new PDO(
'mysql:host=127.0.0.1;dbname=Language;charset=utf8mb4', 'root', ''
);

$base->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$reponse = $base->query(
"SELECT * FROM Lang"
);

} catch (PDOException $e) {
die('ERREUR DE CONNEXION' . $e->getMessage());
}
?>

<?php
require 'connexion.php';
while ($Lang = $reponse->fetch(PDO::FETCH_ASSOC)) {
?>

<dialog id="recompense">
 <img src="<?= htmlspecialchars($Lang['Img']) ?>" alt="">
 <h2><?= htmlspecialchars($Lang['Nom']) ?></h2>
 <p><?= htmlspecialchars($Lang['Description']) ?></p>
</dialog>

<dialog id="reponse">
 <form>
   <input id="inputLang" type="text">
   <p>TAPE UN NOM DE LANGAGE DE PROGRAMMATION</p>
 </form>
</dialog>

<dialog id="dialog" class="bColor1 border2 borderR bord">
            <main class="DFcolum1">
                <section class="DFrow1 DFrowSpaceBetween space">
                  <div class="DFcolum1">
                    <div>
                        <p class="color5 marg0 font2">FIN  DE PARTIE . PLUS DE VIES</p>
                    </div>
                    <div>
                        <h2 class="color4 marg0 font1">Recommencer la partie ?</h2>
                    </div>
                 </div>
                 <div>
                    <button class="buttonX">
                        <p class="marg0">X</p>
                    </button>
                 </div>
                </section>
                <section class="DFrow1 DFrowSpaceBetween space">
                    <div class="bColor2 border1 borderR DFcolum1 stat">
                        <div>
                            <p class="color4 font2">SCORE FINAL</p>
                        </div>
                        <div>
                            <h2 class="color2 font1">/</h2>
                        </div>
                    </div>
                    <div class="bColor2 border1 borderR DFcolum1 stat">
                        <div>
                            <p class="color4 font2">VIES</p>
                        </div>
                        <div>
                            <h2 class="color5 font1">/</h2>
                        </div>
                    </div>
                     <div class="bColor2 border1 borderR DFcolum1 stat">
                        <div>
                            <p class="color4 font2">DURèE</p>
                        </div>
                        <div>
                            <h2 class="color4 font1">:</h2>
                        </div>
                    </div>
                </section>
                <section class="bColor2 border1 borderR DFrow1 space">
                    <div class="DFrow1 DFrowSpaceBetween">
                        <div>
                            <p class="color4 stat2">DERNIèRES REFERENCES TROUVéES</p>
                        </div>
                        <div>
                            <p class="color3 font2">validées</p>
                        </div>
                    </div>
                    <div>
                    </div>
                </section>
                <section class="space">
                   <form>
                     <input type="checkbox" checked>
                     <label class="color4 font2S">Effacer la sauvegarde locale précédente</label>
                    </form>
                </section>
                <section class="DFrow1 DFrowEnd space">
                    <div class="divButton">
                        <button class="button1">
                            <p class="color4 font1">MENU PRINCIPAL</p>
                        </button>
                    </div>
                    <div>
                        <button class="button2">
                            <p class="font1">↻ RECOMMENCER LA PARTIE</p>
                        </button>
                    </div>
                </section>
            </main>
           </dialog>

<?php
}
?>

<?php
$recompense = document.querySelector("#recompense");
$reponse = document.querySelecrtor("#reponse");
$dialog = document.querySelector("#dialog");
$live = 3;
$points = 0;

const isAuthorized = true;
if (isAuthorized && !dialog.open) {
  $dialog.showModal();
}

if ($points == 27) {
    header("Location: Fin de partie.php");
    exit();
}

if ($live = 0) {
     header("Location: Fin de partie.php");
    exit();
};

if ($inputLang === htmlspecialchars($Lang) && !empty($NomPourReponse1)) {
} elseif ($inputLang === htmlspecialchars($Lang) && !empty($NomPourReponse2)) {
    $points + 1; 
    $recompense.open;
} else {
    $live - 1;  
}

?>