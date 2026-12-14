<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

/** Parametres modifiables depuis l'admin. Seules les cles de SCHEMA existent : tout le reste est ignore. */
final class Setting
{
    /** cle => [libelle, type (text|textarea|number|phone), regles/longueur max, aide, valeur par defaut] */
    public const SCHEMA = [
        'stat_regions'       => ['Régions d\'intervention (page d\'accueil)', 'number', 3, '', '15'],
        'stat_domains'       => ['Domaines d\'action (page d\'accueil)', 'number', 3, '', '10'],
        'stat_beneficiaries' => ['Bénéficiaires directs (page d\'accueil)', 'number', 9, 'Nombre exact et à jour.', '10000'],
        'whatsapp_number'    => ['Numéro WhatsApp', 'phone', 20, 'Avec l\'indicatif du pays, sans espace ni « + » : ex. 22370000000. Laissez vide pour masquer le bouton.', ''],
        'support_intro'      => ['Page « Soutenir » : texte d\'introduction', 'textarea', 1500, 'Expliquez à quoi servent les dons. Séparez les paragraphes par une ligne vide.', ''],
        'support_orange'     => ['Orange Money : numéro et nom du titulaire', 'text', 150, '', ''],
        'support_moov'       => ['Moov Money : numéro et nom du titulaire', 'text', 150, '', ''],
        'support_bank'       => ['Compte bancaire (banque, IBAN, titulaire)', 'textarea', 500, 'Seulement des informations que vous acceptez de rendre publiques.', ''],
        'support_note'       => ['Page « Soutenir » : précision (reçu, contact…)', 'text', 250, '', ''],
    ];

    /** @var array<string,string>|null */
    private static ?array $cache = null;

    public static function all(): array
    {
        if (self::$cache === null) {
            self::$cache = [];
            try {
                foreach (Database::all('SELECT `key`, `value` FROM settings') as $r) {
                    self::$cache[(string) $r['key']] = (string) $r['value'];
                }
            } catch (\Throwable $e) {
                error_log('Parametres indisponibles : ' . $e->getMessage()); // table absente avant migration : valeurs par defaut
            }
        }
        return self::$cache;
    }

    public static function get(string $key): string
    {
        $all = self::all();
        return $all[$key] ?? (self::SCHEMA[$key][4] ?? '');
    }

    public static function set(string $key, string $value): void
    {
        if (!isset(self::SCHEMA[$key])) {
            throw new \InvalidArgumentException('Parametre inconnu.');
        }
        Database::run(
            'INSERT INTO settings (`key`, `value`, updated_at) VALUES (?, ?, NOW()) ON DUPLICATE KEY UPDATE `value` = VALUES(`value`), updated_at = NOW()',
            [$key, $value]
        );
        self::$cache = null;
    }
}
