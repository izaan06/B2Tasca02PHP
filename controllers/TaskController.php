<?php
require_once "models/Tasca.php";
require_once "helpers/FlashMessages.php";
require_once "helpers/Validator.php";

class TaskController {
    // Instància del model Tasca
    private $tasca;

    // Constructor: crea una instància del model Tasca
    public function __construct() {
        $this->tasca = new Tasca();
    }

    // Mostra el llistat de tasques
    public function index() {
        $tasques = $this->tasca->all(); // Obté totes les tasques
        require "views/tasques/index.php"; // Carrega la vista del llistat
    }

    // Mostra el formulari per crear una nova tasca
    public function create() {
        require "views/tasques/create.php"; // Carrega la vista de creació
    }

    // Desa la nova tasca a la base de dades
    public function store() {
        $nom = $_POST['nom'] ?? ''; // Obté el nom del formulari

        if (Validator::required($nom)) { // Valida que el camp no estigui buit
            $this->tasca->create($nom); // Crea la tasca
            FlashMessages::add('success', 'Tasca creada correctament!');
            header("Location: /mvc/tasques"); // Redirigeix al llistat
        } else {
            FlashMessages::add('error', 'El camp nom és obligatori!');
            header("Location: /mvc/tasques/create"); // Redirigeix al formulari
        }
    }

    // Mostra el formulari per editar una tasca existent
    public function edit($id) {
        $tasca = $this->tasca->find($id); // Obté la tasca per ID
        require "views/tasques/edit.php"; // Carrega la vista d'edició
    }

    // Actualitza la tasca a la base de dades
    public function update($id) {
        $nom = $_POST['nom'] ?? ''; // Obté el nou nom

        if (Validator::required($nom)) { // Valida que no estigui buit
            $this->tasca->update($id, $nom); // Actualitza la tasca
            FlashMessages::add('success', 'Tasca actualitzada correctament!');
            header("Location: /mvc/tasques"); // Redirigeix al llistat
        } else {
            FlashMessages::add('error', 'El camp nom és obligatori!');
            header("Location: /mvc/tasques/$id/edit"); // Redirigeix al formulari
        }
    }

    // Elimina una tasca
    public function delete($id) {
        $this->tasca->delete($id); // Elimina la tasca per ID
        FlashMessages::add('success', 'Tasca eliminada!');
        header("Location: /mvc/tasques"); // Redirigeix al llistat
    }
}
