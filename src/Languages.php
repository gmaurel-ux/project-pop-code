<?php // Accès aux données : requêtes préparées uniquement
class Languages {
 const PUB='name,label,type,color,extensions,alternatives,description,logo';
 private static function out(array $r):array{ foreach(['extensions','alternatives'] as $k)$r[$k]=json_decode($r[$k]??'[]',true)?:[]; return $r; }
 static function active():array{ return array_map([self::class,'out'],Db::pdo()->query('SELECT '.self::PUB.' FROM languages WHERE active=1 ORDER BY label')->fetchAll()); }
 static function byName(string $n):?array{ $s=Db::pdo()->prepare('SELECT '.self::PUB.' FROM languages WHERE active=1 AND name=?'); $s->execute([mb_strtolower($n)]); $r=$s->fetch(); return $r?self::out($r):null; }
 static function search(string $q=''):array{ $s=Db::pdo()->prepare('SELECT * FROM languages WHERE name LIKE ? OR label LIKE ? ORDER BY label'); $s->execute(["%$q%","%$q%"]); return $s->fetchAll(); }
 static function get(int $id):?array{ $s=Db::pdo()->prepare('SELECT * FROM languages WHERE id=?'); $s->execute([$id]); return $s->fetch()?:null; }
 static function toggle(int $id){ Db::pdo()->prepare('UPDATE languages SET active=1-active WHERE id=?')->execute([$id]); }
 static function delete(int $id){ Db::pdo()->prepare('DELETE FROM languages WHERE id=?')->execute([$id]); }
 static function save(array $d):?string{ // retourne un message d'erreur ou null
  $name=mb_strtolower(trim($d['name']??'')); $label=trim($d['label']??'');
  if(!preg_match('/^[a-z0-9+#.\- ]{1,50}$/',$name))return 'Nom invalide';
  if($label===''||mb_strlen($label)>80)return 'Label invalide';
  $color=trim($d['color']??''); if($color!==''&&!preg_match('/^#[0-9a-fA-F]{6}$/',$color))return 'Couleur invalide (#rrggbb)';
  $alts=json_encode(array_values(array_filter(array_map(fn($x)=>mb_strtolower(trim($x)),explode(',',$d['alternatives']??'')))));
  $v=[$name,$label,trim($d['type']??''),$color?:null,$alts,trim($d['description']??''),trim($d['logo']??'')];
  try{ if(!empty($d['id'])) Db::pdo()->prepare('UPDATE languages SET name=?,label=?,type=?,color=?,alternatives=?,description=?,logo=? WHERE id=?')->execute([...$v,(int)$d['id']]);
   else Db::pdo()->prepare('INSERT INTO languages(name,label,type,color,alternatives,description,logo) VALUES(?,?,?,?,?,?,?)')->execute($v);
  }catch(PDOException $e){ return 'Ce nom existe déjà'; }
  return null; }
}
