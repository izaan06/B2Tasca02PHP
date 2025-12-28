<?php
class FlashMessages {
    // Afegeix un missatge flash a la sessió
    public static function add($type, $message) {
        // Guarda el missatge dins d'un array a $_SESSION
        $_SESSION['flash_messages'][] = ['type' => $type, 'message' => $message];
    }

    // Mostra tots els missatges flash i els elimina de la sessió
    public static function display() {
        if (!empty($_SESSION['flash_messages'])) {
            // Recorre tots els missatges i els mostra amb les classes de Bootstrap
            foreach ($_SESSION['flash_messages'] as $msg) {
                echo "<div class='alert alert-{$msg['type']}'>{$msg['message']}</div>";
            }
            // Un cop mostrats, elimina els missatges per no repetir-los
            unset($_SESSION['flash_messages']);
        }
    }
}
