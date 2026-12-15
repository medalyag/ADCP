<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Validation cote serveur (la validation JavaScript n'est qu'un confort).
 * Regles : required | email | min:n | max:n | decimal | in:a,b | date | datetime | int | phone | url | bool
 */
final class Validator
{
    /** @return array{0: array<string,mixed>, 1: array<string,string>} [donnees propres, erreurs] */
    public static function check(array $input, array $rules, array $labels = []): array
    {
        $clean = [];
        $errors = [];
        foreach ($rules as $field => $ruleString) {
            $rulesList = explode('|', $ruleString);
            $label = $labels[$field] ?? $field;
            $raw = $input[$field] ?? null;
            $value = is_string($raw) ? trim(str_replace("\0", '', $raw)) : (is_scalar($raw) ? (string) $raw : '');
            // Normalise les retours a la ligne
            $value = str_replace("\r\n", "\n", $value);

            if ($value === '') {
                if (in_array('required', $rulesList, true)) {
                    $errors[$field] = self::m('%s est obligatoire.', $label);
                }
                $clean[$field] = in_array('bool', $rulesList, true) ? 0 : null;
                continue;
            }

            foreach ($rulesList as $rule) {
                [$name, $arg] = array_pad(explode(':', $rule, 2), 2, null);
                $err = match ($name) {
                    'email' => filter_var($value, FILTER_VALIDATE_EMAIL) && mb_strlen($value) <= 190 ? null : self::m("%s n'est pas valide.", $label),
                    'min' => mb_strlen($value) >= (int) $arg ? null : self::m('%1$s doit contenir au moins %2$s caractères.', $label, $arg),
                    'max' => mb_strlen($value) <= (int) $arg ? null : self::m('%1$s ne doit pas dépasser %2$s caractères.', $label, $arg),
                    'in' => in_array($value, explode(',', (string) $arg), true) ? null : self::m('%s contient une valeur non autorisée.', $label),
                    'int' => preg_match('/^\d{1,9}$/', $value) ? null : self::m('%s doit être un nombre entier.', $label),
                    'decimal' => preg_match('/^\d{1,10}([.,]\d{1,2})?$/', $value) ? null : self::m('%s doit être un nombre positif (ex. 125 ou 12,5).', $label),
                    'date' => self::validDate($value, 'Y-m-d') ? null : self::m("%s n'est pas une date valide.", $label),
                    'datetime' => self::validDate($value, 'Y-m-d\TH:i') ? null : self::m("%s n'est pas une date valide.", $label),
                    'phone' => preg_match('/^\+?[0-9 ().-]{6,25}$/', $value) ? null : self::m("%s n'est pas un numéro valide.", $label),
                    'url' => preg_match('#^https?://#i', $value) && filter_var($value, FILTER_VALIDATE_URL) ? null : self::m('%s doit être une adresse web valide (http/https).', $label),
                    default => null,
                };
                if ($err !== null) {
                    $errors[$field] = $err;
                    break;
                }
            }
            if (in_array('bool', $rulesList, true)) {
                $clean[$field] = in_array($value, ['1', 'on', 'true'], true) ? 1 : 0;
            } elseif (in_array('datetime', $rulesList, true) && !isset($errors[$field])) {
                $clean[$field] = str_replace('T', ' ', $value) . ':00';
            } else {
                $clean[$field] = $value;
            }
        }
        return [$clean, $errors];
    }

    /** Message traduit : le modele est cherche dans app/lang/en.php, le libelle aussi. */
    private static function m(string $template, string $label, ?string $arg = null): string
    {
        $args = [Lang::t($label)];
        if ($arg !== null) {
            $args[] = $arg;
        }
        return vsprintf(Lang::t($template), $args);
    }

    private static function validDate(string $value, string $format): bool
    {
        $d = \DateTime::createFromFormat($format, $value);
        return $d !== false && $d->format($format) === $value;
    }
}
