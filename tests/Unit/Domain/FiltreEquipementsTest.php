<?php

declare(strict_types=1);

namespace Epiclub\Tests\Unit\Domain;

use Epiclub\Domain\CategorieManager;
use Epiclub\Domain\EmplacementManager;
use Epiclub\Domain\FiltreEquipements;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class FiltreEquipementsTest extends TestCase
{
    private const JOUR = '2026-12-25';

    /** @return list<array<string, mixed>> */
    private static function equipements(): array
    {
        return [
            ['id' => 1, 'reference' => 'B1', 'libelle' => 'Câble', 'categorie_id' => 1, 'emplacement_id' => 7,
                'categorie' => ['libelle' => 'Cordes', 'est_epi' => 1],
                'date_fin_utilisation' => null, 'date_dernier_controle' => '2025-12-25'],
            ['id' => 2, 'reference' => 'A2', 'libelle' => 'Dégaine', 'categorie_id' => 2, 'emplacement_id' => null,
                'categorie' => ['libelle' => 'Autres', 'est_epi' => 0],
                'date_fin_utilisation' => self::JOUR, 'date_dernier_controle' => '2025-12-24'],
            ['id' => 3, 'reference' => 'C3', 'libelle' => 'Casque', 'categorie_id' => 1, 'emplacement_id' => 8,
                'categorie' => ['libelle' => 'Cordes', 'est_epi' => 1],
                'date_fin_utilisation' => '2026-12-26', 'date_dernier_controle' => null],
        ];
    }

    /** @return array<string, array{0: array<string, mixed>, 1: list<int>}> */
    public static function filtres(): array
    {
        return [
            'aucun' => [[], [1, 2, 3]],
            'vides' => [['categorie' => '', 'epi' => '', 'en_service' => '', 'emplacement' => '', 'dernier_controle' => ''], [1, 2, 3]],
            'catégorie' => [['categorie' => '1'], [1, 3]],
            'EPI' => [['epi' => '1'], [1, 3]],
            'non EPI' => [['epi' => '0'], [2]],
            'en service' => [['en_service' => 'oui'], [1, 3]],
            'plus en service (échéance du jour comprise)' => [['en_service' => 'non'], [2]],
            'emplacement' => [['emplacement' => '7'], [1]],
            'sans emplacement' => [['emplacement' => 'null'], [2]],
            'contrôlé il y a plus d\'un an, ou jamais' => [['dernier_controle' => 'plus_1_an'], [2, 3]],
            'contrôlé il y a moins d\'un an' => [['dernier_controle' => 'moins_1_an'], [1]],
            'valeur inconnue ignorée' => [['dernier_controle' => 'x', 'en_service' => 'x'], [1, 2, 3]],
            'cumul' => [['categorie' => '1', 'dernier_controle' => 'plus_1_an'], [3]],
        ];
    }

    /**
     * @param array<string, mixed> $filtres
     * @param list<int> $attendus
     */
    #[DataProvider('filtres')]
    public function testFiltrer(array $filtres, array $attendus): void
    {
        self::assertSame($attendus, array_column(FiltreEquipements::filtrer(self::equipements(), $filtres, self::JOUR), 'id'));
    }

    public function testTrier(): void
    {
        $ids = static fn (string $ordre, string $sens): array
            => array_column(FiltreEquipements::trier(self::equipements(), $ordre, $sens), 'id');

        self::assertSame([2, 1, 3], $ids('reference', 'asc'));
        self::assertSame([3, 1, 2], $ids('reference', 'desc'));
        self::assertSame([2, 1, 3], $ids('categorie', 'asc'));
        self::assertSame([2, 3, 1], $ids('date_fin', 'asc'), 'Sans date de fin : en dernier.');
        self::assertSame([3, 2, 1], $ids('date_dernier_controle', 'asc'), 'Jamais contrôlé : en premier.');
        self::assertSame([1, 2, 3], $ids('inconnu', 'asc'));
    }

    public function testRechercher(): void
    {
        self::assertSame([1], array_column(FiltreEquipements::rechercher(self::equipements(), ' CABLE '), 'id'));
        self::assertSame([2], array_column(FiltreEquipements::rechercher(self::equipements(), 'a2'), 'id'));
        self::assertCount(3, FiltreEquipements::rechercher(self::equipements(), null));
    }

    /** Une requête par relation, quel que soit le nombre d'équipements. */
    public function testAvecRelationsEnUneRequeteParRelation(): void
    {
        $categories = $this->createMock(CategorieManager::class);
        $categories->expects(self::once())->method('findIds')->with([1, 9])->willReturn([1 => ['id' => 1, 'libelle' => 'Cordes']]);
        $categories->expects(self::never())->method('findId');
        $emplacements = $this->createMock(EmplacementManager::class);
        $emplacements->expects(self::never())->method('findIds');

        $r = FiltreEquipements::avecRelations([
            ['id' => 1, 'categorie_id' => 1, 'emplacement_id' => null],
            ['id' => 2, 'categorie_id' => 1, 'emplacement_id' => null],
            ['id' => 3, 'categorie_id' => 9, 'emplacement_id' => null],
        ], $categories, $emplacements);

        self::assertSame(['Cordes', 'Cordes', null], array_map(static fn (array $e) => $e['categorie']['libelle'] ?? null, $r));
        self::assertArrayNotHasKey('emplacement', $r[0]);
    }
}
