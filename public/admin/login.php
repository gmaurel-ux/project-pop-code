<?php require __DIR__.'/../../src/bootstrap.php'; session_start(); $err='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $s=Db::pdo()->prepare('SELECT * FROM admins WHERE username=?'); $s->execute([$_POST['u']??'']); $a=$s->fetch();
 if($a&&password_verify($_POST['p']??'',$a['password_hash'])){ session_regenerate_id(true); $_SESSION['admin']=$a['id']; header('Location: index.php'); exit; }
 $err='Identifiants incorrects'; } ?>
<!doctype html><meta charset=utf-8><title>Connexion</title><link rel=stylesheet href=admin.css>
<form method=post class=card><h1>POP CODE · Admin</h1><?=$err?"<p class=err>".h($err)."</p>":''?>
<input name=u placeholder="Identifiant" required><input name=p type=password placeholder="Mot de passe" required><button>Connexion</button></form>
