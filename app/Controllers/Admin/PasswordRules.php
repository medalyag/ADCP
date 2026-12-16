<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

final class PasswordRules
{
    /** Retourne un message d'erreur, ou null si le mot de passe est acceptable. */
    public static function check(string $password, string $confirm, string $email = ''): ?string
    {
        if (mb_strlen($password) < 12) {
            return 'Le mot de passe doit contenir au moins 12 caractères.';
        }
        if (strlen($password) > 200) {
            return 'Le mot de passe est trop long.';
        }
        if (!preg_match('/\p{L}/u', $password) || !preg_match('/\d/', $password)) {
            return 'Le mot de passe doit contenir au moins une lettre et un chiffre.';
        }
        if ($email !== '' && stripos($password, explode('@', $email)[0]) !== false && strlen(explode('@', $email)[0]) >= 4) {
            return "Le mot de passe ne doit pas contenir votre identifiant d'email.";
        }
        $plain = strtolower(preg_replace('/[^a-z0-9]/i', '', $password) ?? '');
        foreach (['motdepasse', 'password', 'azerty', 'qwerty', '123456789', 'adcp', 'mali2026', 'bamako', 'segou', 'sebougou'] as $weak) {
            if (str_contains($plain, $weak) && strlen($plain) < strlen($weak) + 6) {
                return 'Ce mot de passe est trop facile à deviner. Choisissez une phrase plus originale.';
            }
        }
        if (!hash_equals($password, $confirm)) {
            return 'Les deux mots de passe ne sont pas identiques.';
        }
        return null;
    }
}
