<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\Session;

/** Protections communes des formulaires publics contre les robots. */
final class FormGuard
{
    public static function arm(string $form): void
    {
        Session::set("ts_$form", time());
    }

    /** Vrai si la soumission ressemble a un robot : champ piege rempli ou envoi instantane. */
    public static function looksLikeBot(Request $r, string $form): bool
    {
        if ((string) $r->post('company_site', '') !== '') {
            return true;
        }
        $armed = (int) Session::get("ts_$form", 0);
        return $armed === 0 || (time() - $armed) < 3;
    }
}
