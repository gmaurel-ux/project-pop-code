<?php require __DIR__.'/../../src/bootstrap.php'; session_start();
if(empty($_SESSION['admin'])){ header('Location: login.php'); exit; }
$_SESSION['csrf']??=bin2hex(random_bytes(16)); $msg='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 if(!hash_equals($_SESSION['csrf'],$_POST['csrf']??''))die('CSRF');
 $id=(int)($_POST['id']??0);
 switch($_POST['action']??''){
  case 'toggle': Languages::toggle($id); break;
  case 'delete': Languages::delete($id); break;
  case 'save': $msg=Languages::save($_POST)?:'Enregistré ✔'; break;
  case 'import': try{ $r=Importer::run(); $msg="Import : {$r['created']} créés, {$r['updated']} mis à jour".($r['missing']?' — introuvables : '.implode(', ',$r['missing']):''); }catch(Throwable $e){ $msg='Échec de l’import : '.$e->getMessage(); } break;
 } }
$q=trim($_GET['q']??''); $rows=Languages::search($q); $edit=isset($_GET['edit'])?(Languages::get((int)$_GET['edit'])??[]):null;
$t=h($_SESSION['csrf']); ?>
<!doctype html><meta charset=utf-8><title>Back office</title><link rel=stylesheet href=admin.css>
<header><b>POP CODE · Back office</b><a href=logout.php>Déconnexion</a></header><main>
<?php if($msg)echo '<p class=msg>'.h($msg).'</p>'; ?>
<form method=post><input type=hidden name=csrf value="<?=$t?>"><input type=hidden name=action value=import><button>Lancer l’import Linguist</button></form>
<form method=get class=row><input name=q value="<?=h($q)?>" placeholder="Rechercher…"><button>Chercher</button><a href="?edit=0">+ Ajouter</a></form>
<?php if($edit!==null): ?>
<form method=post class=card><input type=hidden name=csrf value="<?=$t?>"><input type=hidden name=action value=save><input type=hidden name=id value="<?=h($edit['id']??'')?>">
 <input name=name placeholder="Réponse attendue" value="<?=h($edit['name']??'')?>" required><input name=label placeholder="Nom affiché" value="<?=h($edit['label']??'')?>" required>
 <input name=type placeholder="Type" value="<?=h($edit['type']??'')?>"><input name=color placeholder="#rrggbb" value="<?=h($edit['color']??'')?>">
 <input name=alternatives placeholder="Alternatives (virgules)" value="<?=h(implode(', ',json_decode($edit['alternatives']??'[]',true)?:[]))?>">
 <input name=logo placeholder="Logo (chemin)" value="<?=h($edit['logo']??'')?>"><textarea name=description placeholder="Description"><?=h($edit['description']??'')?></textarea><button>Enregistrer</button></form>
<?php endif; ?>
<table><tr><th>Logo<th>Nom<th>Type<th>Statut<th></tr>
<?php foreach($rows as $l): ?><tr><td><img src="../<?=h($l['logo'])?>" width=28 alt=""><td><?=h($l['label'])?><td><?=h($l['type'])?><td><?=$l['active']?'Actif':'Inactif'?>
<td class=row><a href="?edit=<?=$l['id']?>">Modifier</a>
 <form method=post><input type=hidden name=csrf value="<?=$t?>"><input type=hidden name=id value=<?=$l['id']?>><button name=action value=toggle>Activer/Désactiver</button></form>
 <form method=post onsubmit="return confirm('Supprimer ce langage ?')"><input type=hidden name=csrf value="<?=$t?>"><input type=hidden name=id value=<?=$l['id']?>><button name=action value=delete>Supprimer</button></form></tr>
<?php endforeach; ?></table></main>
