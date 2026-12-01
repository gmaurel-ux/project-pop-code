<?php
class Db { static ?PDO $p=null;
 static function pdo():PDO { if(!self::$p){ $c=require __DIR__.'/../config.php';
  self::$p=new PDO($c['dsn'],$c['user'],$c['pass'],[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false]);}
  return self::$p; } }
