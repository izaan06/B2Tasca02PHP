<?php
class Database {
    // Instància única de la classe (patró singleton)
    private static $instance = null;
    
    // Objecte PDO per la connexió a la base de dades
    private $pdo;

    // Constructor privat per evitar que es pugui instanciar directament
    private function __construct() {
        // Dades de connexió
        $host = "127.0.0.1"; 
        $db   = "mvc_tasks";
        $user = "root";
        $pass = ""; 
        $port = 3307; 

        try {
            // Creació de la connexió PDO amb codificació UTF-8
            $this->pdo = new PDO("mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4", $user, $pass);
            
            // Configuració per llançar excepcions en cas d'error
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            // Si hi ha error, mostra el missatge i atura l'execució
            die("Error BBDD: " . $e->getMessage());
        }
    }

    // Mètode per obtenir la instància única de la classe
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    // Mètode per obtenir la connexió PDO
    public function getConnection() {
        return $this->pdo;
    }
}
