<?php
class EmailSimule
{
    public static function envoyer(string $destinataire, string $sujet, string $lien): void
    {
        if (isset($lien[0]) && $lien[0] === '/') {
            $base = rtrim((string) (getenv('GARGOTE_BASE_URL') ?: 'http://localhost:8001'), '/');
            $lien = $base . $lien;
        }
        $dossier = dirname(__DIR__, 2) . '/var/outbox';
        if (!is_dir($dossier) && !mkdir($dossier, 0700, true) && !is_dir($dossier)) {
            throw new RuntimeException('La boîte e-mail de démonstration est inaccessible.');
        }
        $nom = date('Ymd-His') . '-' . bin2hex(random_bytes(5)) . '.txt';
        $contenu = "À : {$destinataire}\nObjet : {$sujet}\nLien : {$lien}\n\n";
        if (file_put_contents($dossier . '/' . $nom, $contenu, LOCK_EX) === false) {
            throw new RuntimeException('Impossible de préparer l’e-mail de démonstration.');
        }
    }
}
