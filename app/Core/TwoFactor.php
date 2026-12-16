<?php
declare(strict_types=1);

namespace App\Core;

/** Activation, desactivation et codes de secours de la double authentification. */
final class TwoFactor
{
    private const RECOVERY_COUNT = 8;

    /** Active la 2FA et retourne les codes de secours EN CLAIR (affiches une seule fois). */
    public static function enable(int $userId, string $secret, int $firstStep): array
    {
        $codes = [];
        $hashes = [];
        for ($i = 0; $i < self::RECOVERY_COUNT; $i++) {
            $c = bin2hex(random_bytes(3)) . '-' . bin2hex(random_bytes(3)); // 48 bits
            $codes[] = $c;
            $hashes[] = Security::fingerprint($c);
        }
        Database::run(
            'UPDATE users SET totp_secret = ?, totp_enabled = 1, totp_last_step = ?, totp_recovery = ? WHERE id = ?',
            [Totp::encrypt($secret), $firstStep, json_encode($hashes), $userId]
        );
        return $codes;
    }

    public static function disable(int $userId): void
    {
        Database::run('UPDATE users SET totp_secret = NULL, totp_enabled = 0, totp_last_step = NULL, totp_recovery = NULL, session_epoch = session_epoch + 1 WHERE id = ?', [$userId]);
    }

    /** Valide un code TOTP (usage unique) ou un code de secours pour un utilisateur deja connecte. */
    public static function verifyCode(int $userId, string $code): bool
    {
        $row = Database::one('SELECT totp_secret, totp_last_step, totp_recovery FROM users WHERE id = ? AND totp_enabled = 1', [$userId]);
        if ($row === null) {
            return false;
        }
        $secret = Totp::decrypt($row['totp_secret']);
        $step = $secret !== null ? Totp::verify($secret, $code, (int) $row['totp_last_step']) : null;
        if ($step !== null) {
            return Database::run('UPDATE users SET totp_last_step = ? WHERE id = ? AND (totp_last_step IS NULL OR totp_last_step < ?)', [$step, $userId, $step])->rowCount() === 1;
        }
        return self::consumeRecoveryCode($userId, (string) $row['totp_recovery'], $code);
    }

    public static function isEnabled(int $userId): bool
    {
        return (int) Database::value('SELECT totp_enabled FROM users WHERE id = ?', [$userId]) === 1;
    }

    public static function remainingRecoveryCodes(int $userId): int
    {
        $list = json_decode((string) Database::value('SELECT totp_recovery FROM users WHERE id = ?', [$userId]), true);
        return is_array($list) ? count($list) : 0;
    }

    /** Verifie puis consomme un code de secours (usage unique). */
    public static function consumeRecoveryCode(int $userId, string $json, string $input): bool
    {
        $input = strtolower(trim($input));
        if (!preg_match('/^[a-f0-9]{6}-[a-f0-9]{6}$/', $input)) {
            return false;
        }
        $list = json_decode($json, true);
        if (!is_array($list)) {
            return false;
        }
        $candidate = Security::fingerprint($input);
        foreach ($list as $i => $hash) {
            if (is_string($hash) && hash_equals($hash, $candidate)) {
                unset($list[$i]);
                // Conditionnel sur l'ancienne valeur : protege d'une double utilisation simultanee
                return Database::run(
                    'UPDATE users SET totp_recovery = ? WHERE id = ? AND totp_recovery = ?',
                    [json_encode(array_values($list)), $userId, $json]
                )->rowCount() === 1;
            }
        }
        return false;
    }
}
