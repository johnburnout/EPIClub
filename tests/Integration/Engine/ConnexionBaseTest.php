<?php

declare(strict_types=1);

namespace Epiclub\Tests\Integration\Engine;

use Epiclub\Domain\CategorieManager;
use Epiclub\Domain\EmplacementManager;
use Epiclub\Domain\FournisseurManager;
use Epiclub\Engine\ConnexionBase;
use PHPUnit\Framework\TestCase;

/**
 * [2026-12-26] Connexion partagée par les managers : une seule connexion,
 * transactions communes, reconnexion après une coupure.
 */
final class ConnexionBaseTest extends TestCase
{
    private const NOM = 'TEST-CONNEXION';

    protected function setUp(): void
    {
        $this->nettoyer();
    }

    protected function tearDown(): void
    {
        $this->nettoyer();
    }

    public function testLesManagersPartagentUneConnexion(): void
    {
        self::assertSame(ConnexionBase::partagee(self::config()), ConnexionBase::partagee(self::config()));
        self::assertSame(self::numero(), self::numeroDe(new CategorieManager()));
        self::assertSame(self::numero(), self::numeroDe(new FournisseurManager()));
    }

    public function testAutreConfigurationAutreConnexion(): void
    {
        $autre = ConnexionBase::partagee(['DB_NAME' => 'information_schema'] + self::config());

        self::assertNotSame(ConnexionBase::partagee(self::config()), $autre);
        self::assertSame('information_schema', $autre->query('SELECT DATABASE()')->fetchColumn());
    }

    public function testUneTransactionCouvreTousLesManagers(): void
    {
        $emplacements = new EmplacementManager();
        $emplacements->beginTransaction();
        $emplacements->save(['libelle' => self::NOM]);
        (new FournisseurManager())->save(['nom' => self::NOM]);
        $emplacements->rollBack();

        self::assertNull((new EmplacementManager())->findOneByCriteria(['libelle' => self::NOM]));
        self::assertNull((new FournisseurManager())->findOneByCriteria(['nom' => self::NOM]), 'Écriture d\'un autre manager annulée aussi.');
    }

    /** Une opération longue (sauvegarde) dépasse le wait_timeout du serveur. */
    public function testConnexionCoupeeRouverteApresInactivite(): void
    {
        $avant = self::numero();
        $admin = new \PDO(
            'mysql:host=' . self::config()['DB_HOST'] . ';dbname=' . self::config()['DB_NAME'],
            self::config()['DB_USER'],
            self::config()['DB_PASS'],
            [\PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION]
        );
        $admin->exec("KILL $avant");
        $usage = new \ReflectionProperty(ConnexionBase::class, 'dernierUsage');
        $usage->setValue(null, array_map(static fn (int $t): int => $t - ConnexionBase::INACTIVITE_MAX - 1, $usage->getValue()));

        self::assertNotSame($avant, self::numero());
        self::assertIsArray((new CategorieManager())->findAll());
    }

    /** @return array<string, mixed> */
    private static function config(): array
    {
        return require EPICLUB_CONFIG_FILE;
    }

    private static function numero(): int
    {
        return (int) ConnexionBase::partagee(self::config())->query('SELECT CONNECTION_ID()')->fetchColumn();
    }

    private static function numeroDe(object $manager): int
    {
        $db = (new \ReflectionProperty($manager, 'db'))->getValue($manager);
        return (int) $db->query('SELECT CONNECTION_ID()')->fetchColumn();
    }

    private function nettoyer(): void
    {
        $pdo = ConnexionBase::partagee(self::config());
        $pdo->exec("DELETE FROM emplacement WHERE libelle = '" . self::NOM . "'");
        $pdo->exec("DELETE FROM fournisseur WHERE nom = '" . self::NOM . "'");
    }
}
