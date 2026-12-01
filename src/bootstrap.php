<?php
if (is_file(__DIR__.'/../vendor/autoload.php')) require __DIR__.'/../vendor/autoload.php';
foreach (['Db','Languages','Importer'] as $c) require_once __DIR__."/$c.php";
function h($s){return htmlspecialchars((string)$s,ENT_QUOTES,'UTF-8');}
