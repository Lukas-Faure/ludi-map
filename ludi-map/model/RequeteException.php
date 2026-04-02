<?php

/**
 * Classe d'exception personnalisée pour les erreurs liées aux requêtes.
 */
class RequeteException extends Exception
{
    /**
     * Constructeur de l'exception.
     *
     * @param string $message  Le message de l'exception.
     */
    public function __construct(string $message)
    {
        // Appelle le constructeur parent (Exception).
        parent::__construct($message);
    }

    /**
     * Retourne une chaîne personnalisée pour l'affichage de l'exception.
     *
     * @return string
     */
    public function __toString(): string
    {
        return "{$this->message}\n";
    }
}

?>
