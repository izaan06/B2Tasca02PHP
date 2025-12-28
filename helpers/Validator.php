<?php
class Validator {
    // Mètode estàtic per validar que un camp no estigui buit
    public static function required($value) {
        // Comprova que la variable estigui definida (isset)
        // i que, un cop eliminats els espais en blanc, no sigui una cadena buida
        return isset($value) && trim($value) !== '';
    }
}
