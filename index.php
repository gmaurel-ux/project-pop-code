<?php
require 'connexion.php';
require 'Language.php';

$language = new Language($pdo);
print_r($language->getAll());