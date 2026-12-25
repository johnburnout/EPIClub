<?php

declare(strict_types=1);

namespace Epiclub\Engine;

/**
 * [2026-12-26] Connexion MySQL partagée par tous les managers d'une même
 * requête (auparavant : une connexion par manager, 5 à 9 par page).
 *
 * Conséquence voulue : une transaction ouverte par un manager couvre les
 * écritures de tous les autres (clôture d'un contrôle, correction d'une
 * acquisition).
 *
 * Les opérations qui règlent leur connexion (sauvegarde, restauration,
 * migrations) gardent la leur.
 */
final class ConnexionBase
{
    /** Au-delà de cette inactivité (secondes), la connexion est vérifiée avant réemploi. */
    public const INACTIVITE_MAX = 30;

    /** @var array<string, \PDO> */
    private static array $connexions = [];

    /** @var array<string, int> */
    private static array $dernierUsage = [];

    /**
     * Connexion décrite par la configuration (.env.local.php), ouverte au
     * premier appel puis réutilisée. Configuration différente (installeur,
     * tests) : autre connexion.
     *
     * @param array<string, mixed> $config Clés DB_HOST (« hôte » ou « hôte:port »), DB_NAME, DB_USER, DB_PASS
     * @throws \PDOException
     */
    public static function partagee(array $config): \PDO
    {
        [$hote, $port] = array_pad(explode(':', (string) $config['DB_HOST'], 2), 2, '');
        $dsn = "mysql:host={$hote};dbname={$config['DB_NAME']};charset=utf8mb4" . ($port !== '' ? ";port={$port}" : '');
        $cle = hash('sha256', serialize([$dsn, $config['DB_USER'], $config['DB_PASS']]));

        $connexion = self::$connexions[$cle] ?? null;
        if ($connexion !== null
            && time() - self::$dernierUsage[$cle] > self::INACTIVITE_MAX
            && !$connexion->inTransaction()
            && !self::repond($connexion)
        ) {
            // Coupée par le serveur (wait_timeout) pendant une opération
            // longue : sauvegarde, restauration, mise à jour.
            $connexion = null;
        }

        self::$connexions[$cle] = $connexion ?? self::ouvrir($dsn, (string) $config['DB_USER'], (string) $config['DB_PASS']);
        self::$dernierUsage[$cle] = time();

        return self::$connexions[$cle];
    }

    private static function ouvrir(string $dsn, string $utilisateur, string $motDePasse): \PDO
    {
        try {
            return new \PDO($dsn, $utilisateur, $motDePasse, [
                \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
                \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
                \PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        } catch (\PDOException $e) {
            throw new \PDOException('Erreur de connexion à la base de données: ' . $e->getMessage());
        }
    }

    private static function repond(\PDO $connexion): bool
    {
        try {
            return @$connexion->query('SELECT 1') !== false;
        } catch (\PDOException) {
            return false;
        }
    }
}
