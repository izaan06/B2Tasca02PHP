<?php
require_once "config/Database.php";

class Tasca {
    // Objecte PDO per la connexió a la base de dades
    private $pdo;

    // Constructor: obté la connexió PDO a través del patró singleton
    public function __construct() {
        $this->pdo = Database::getInstance()->getConnection();
    }

    // Obté totes les tasques ordenades per ID descendent
    public function all() {
        $stmt = $this->pdo->query("SELECT * FROM tasques ORDER BY id DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC); // Retorna un array associatiu
    }

    // Busca una tasca per ID
    public function find($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM tasques WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC); // Retorna una fila associativa
    }

    // Crea una nova tasca amb el nom indicat
    public function create($nom) {
        $stmt = $this->pdo->prepare("INSERT INTO tasques (nom) VALUES (?)");
        return $stmt->execute([$nom]); // Retorna true si s'ha inserit correctament
    }

    // Actualitza el nom d'una tasca existent per ID
    public function update($id, $nom) {
        $stmt = $this->pdo->prepare("UPDATE tasques SET nom = ? WHERE id = ?");
        return $stmt->execute([$nom, $id]); // Retorna true si s'ha actualitzat correctament
    }

    // Elimina una tasca per ID
    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM tasques WHERE id = ?");
        return $stmt->execute([$id]); // Retorna true si s'ha eliminat correctament
    }
}
