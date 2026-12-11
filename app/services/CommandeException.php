<?php
class CommandeException extends RuntimeException
{
    private array $erreurs;

    public function __construct(string $message, array $erreurs = [], ?Throwable $previous = null)
    {
        parent::__construct($message, 0, $previous);
        $this->erreurs = $erreurs;
    }

    public function erreurs(): array
    {
        return $this->erreurs;
    }
}
