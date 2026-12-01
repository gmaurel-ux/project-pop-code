<?php
use Symfony\Component\Yaml\Yaml;
class Importer {
 // Liste blanche : réponse => [nom Linguist, label, alternatives, description FR]
 const WHITELIST=[
 'html'=>['HTML','HTML',[],'Langage de balisage qui structure les pages web.'],
 'javascript'=>['JavaScript','JavaScript',['js'],'Langage des navigateurs, aussi utilisé côté serveur avec Node.js.'],
 'css'=>['CSS','CSS',[],'Feuilles de style qui mettent en forme les pages web.'],
 'python'=>['Python','Python',['py'],'Langage lisible, roi de la data, de l’IA et des scripts.'],
 'java'=>['Java','Java',[],'Langage orienté objet, portable grâce à la JVM.'],
 'bash'=>['Shell','Bash',['shell','sh'],'Interpréteur de commandes des systèmes Unix.'],
 'powershell'=>['PowerShell','PowerShell',['posh'],'Shell et langage de script de Microsoft.'],
 'c#'=>['C#','C#',['csharp','c sharp'],'Langage de Microsoft pour .NET, les jeux Unity et les apps.'],
 'php'=>['PHP','PHP',[],'Langage serveur très répandu pour le web.'],
 'c++'=>['C++','C++',['cpp'],'Extension de C orientée objet, performante.'],
 'typescript'=>['TypeScript','TypeScript',['ts'],'JavaScript avec un système de types statiques.'],
 'c'=>['C','C',[],'Langage bas niveau historique, base de nombreux systèmes.'],
 'objective-c'=>['Objective-C','Objective-C',['objc','objective c'],'Ancien langage des apps Apple, remplacé par Swift.'],
 'ruby'=>['Ruby','Ruby',['rb'],'Langage élégant, rendu célèbre par Ruby on Rails.'],
 'go'=>['Go','Go',['golang'],'Langage compilé de Google, simple et concurrent.'],
 'assembly'=>['Assembly','Assembly',['asm','assembleur'],'Langage le plus proche du processeur.'],
 'swift'=>['Swift','Swift',[],'Langage moderne d’Apple pour iOS et macOS.'],
 'kotlin'=>['Kotlin','Kotlin',[],'Langage officiel d’Android, compatible JVM.'],
 'r'=>['R','R',[],'Langage dédié aux statistiques et à la visualisation.'],
 'vba'=>['VBA','VBA',['visual basic for applications'],'Langage de macros de Microsoft Office.'],
 'scala'=>['Scala','Scala',[],'Mélange de programmation objet et fonctionnelle sur la JVM.'],
 'rust'=>['Rust','Rust',[],'Langage rapide et sûr en mémoire, sans ramasse-miettes.'],
 'dart'=>['Dart','Dart',[],'Langage de Google derrière le framework Flutter.'],
 'elixir'=>['Elixir','Elixir',[],'Langage fonctionnel robuste, bâti sur la machine Erlang.'],
 'clojure'=>['Clojure','Clojure',[],'Dialecte moderne de Lisp sur la JVM.'],
 'webassembly'=>['WebAssembly','WebAssembly',['wasm'],'Format binaire rapide exécuté par les navigateurs.'],
 'sql'=>['SQL','SQL',[],'Langage d’interrogation des bases de données relationnelles.'],
 ];
 static function slug(string $n):string{ return str_replace(['#','+'],['sharp','p'],$n); }
 static function run():array{
  $c=require __DIR__.'/../config.php'; $f=__DIR__.'/../data/languages.yml';
  if(!is_file($f)) file_put_contents($f,file_get_contents($c['linguist_url']));
  $yaml=Yaml::parseFile($f); $idx=[];                       // index nom + alias en minuscules
  foreach($yaml as $n=>$d){ $idx[mb_strtolower($n)]=$d; foreach($d['aliases']??[] as $a)$idx[mb_strtolower($a)]??=$d; }
  $r=['created'=>0,'updated'=>0,'missing'=>[]];
  $st=Db::pdo()->prepare('INSERT INTO languages(linguist_id,name,label,type,color,extensions,alternatives,description,logo)
        VALUES(:id,:n,:l,:t,:c,:e,:a,:d,:g)
        ON DUPLICATE KEY UPDATE label=VALUES(label),type=VALUES(type),color=VALUES(color),extensions=VALUES(extensions)'); // garde les champs édités à la main
  foreach(self::WHITELIST as $key=>[$ln,$label,$alts,$desc]){
   $d=$idx[mb_strtolower($ln)]??null; if(!$d||!isset($d['language_id'])){$r['missing'][]=$key;continue;}
   $st->execute([':id'=>$d['language_id'],':n'=>$key,':l'=>$label,':t'=>$d['type']??null,':c'=>$d['color']??null,
    ':e'=>json_encode($d['extensions']??[]),':a'=>json_encode($alts),':d'=>$desc,':g'=>'img/logos/'.self::slug($key).'.svg']);
   $st->rowCount()===1?$r['created']++:$r['updated']++;
  } return $r; }
}
