<?php
declare(strict_types=1);

namespace App\Core;

final class Request
{
    private function __construct(
        public readonly string $method,
        public readonly string $path,
        private readonly array $query,
        private readonly array $post,
        public readonly array $files,
    ) {
    }

    public static function capture(): self
    {
        $method = strtoupper((string) ($_SERVER['REQUEST_METHOD'] ?? 'GET'));
        return new self($method, self::currentPath(), $_GET, $_POST, $_FILES);
    }

    /** Chemin de la requete : sans sous-dossier, normalise, et traduit si l'adresse admin est secrete. */
    public static function currentPath(): string
    {
        $uri = (string) ($_SERVER['REQUEST_URI'] ?? '/');
        $path = rawurldecode((string) parse_url($uri, PHP_URL_PATH));

        $base = rtrim((string) Config::get('base_path', ''), '/');
        if ($base !== '' && str_starts_with($path, $base)) {
            $path = substr($path, strlen($base));
        }
        // Normalisation : pas d'octet nul, un seul slash initial, pas de slashs doubles
        $path = str_replace("\0", '', $path);
        $path = '/' . trim(preg_replace('#/+#', '/', $path) ?? '/', '/');

        $path = Lang::detect($path);
        if (Lang::isEn() && (str_starts_with($path, '/admin') || AdminPath::toInternal($path) !== $path)) {
            return '/__introuvable__'; // l'administration n'existe pas sous /en
        }
        return AdminPath::toInternal($path);
    }

    public function query(string $key, mixed $default = null): mixed
    {
        return $this->query[$key] ?? $default;
    }

    public function post(string $key, mixed $default = null): mixed
    {
        return $this->post[$key] ?? $default;
    }

    public function allPost(): array
    {
        return $this->post;
    }

    public function ip(): string
    {
        $ip = (string) ($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0');
        // X-Forwarded-For n'est lu QUE si la requete vient d'un proxy declare dans config 'trusted_proxies'
        $trusted = Config::get('trusted_proxies', []);
        if (is_array($trusted) && $trusted !== [] && in_array($ip, $trusted, true) && !empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            $chain = array_map('trim', explode(',', (string) $_SERVER['HTTP_X_FORWARDED_FOR']));
            // on remonte la chaine depuis la droite jusqu'a la premiere adresse non fiable
            for ($i = count($chain) - 1; $i >= 0; $i--) {
                if (!filter_var($chain[$i], FILTER_VALIDATE_IP)) {
                    break;
                }
                $ip = $chain[$i];
                if (!in_array($chain[$i], $trusted, true)) {
                    break;
                }
            }
        }
        return filter_var($ip, FILTER_VALIDATE_IP) ? $ip : '0.0.0.0';
    }
}
