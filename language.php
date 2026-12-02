<?php

require 'connexion.php';

class Language {

    var $pdo;

    function __construct($pdo) {
        $this->pdo = $pdo;
    }

    function getAll() {
        return $this->pdo->query("SELECT * FROM language ORDER BY name")->fetchAll();
    }

    function getById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM language WHERE language_id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    function create($name) {
        $stmt = $this->pdo->prepare("INSERT INTO language (name) VALUES (?)");
        return $stmt->execute([trim($name)]);
    }

    function update($id, $name) {
        $stmt = $this->pdo->prepare("UPDATE language SET name = ? WHERE language_id = ?");
        return $stmt->execute([trim($name), $id]);
    }

    function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM language WHERE language_id = ?");
        return $stmt->execute([$id]);
    }
}