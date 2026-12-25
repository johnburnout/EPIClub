<?php

declare(strict_types=1);

namespace Epiclub\Domain;

use Epiclub\Engine\ListeReferentiel;

/**
 * [2026-12-25] Filtres et tri communs aux listes d'équipements : liste des
 * équipements (page, PDF, Excel, CSV, étiquettes) et équipements à ajouter
 * sur la fiche d'un contrôle. Règles écrites une seule fois : les deux
 * écrans donnent toujours le même résultat pour un même filtre.
 */
final class FiltreEquipements
{
    /** Valeurs du filtre « Dernier contrôle ». */
    public const PLUS_1_AN = 'plus_1_an';
    public const MOINS_1_AN = 'moins_1_an';

    /**
     * Ajoute à chaque équipement sa catégorie et son emplacement, en une
     * requête par relation. Clé absente si l'équipement n'en a pas, null si
     * la relation est introuvable ; ordre conservé.
     *
     * @param array<int|string, array<string, mixed>> $equipements
     * @return array<int|string, array<string, mixed>>
     */
    public static function avecRelations(array $equipements, CategorieManager $categories, EmplacementManager $emplacements): array
    {
        foreach (['categorie' => $categories, 'emplacement' => $emplacements] as $relation => $manager) {
            $ids = array_values(array_unique(array_filter(array_column($equipements, $relation . '_id'))));
            $parId = $ids === [] ? [] : $manager->findIds($ids);
            foreach ($equipements as $i => $e) {
                if (isset($e[$relation . '_id'])) {
                    $equipements[$i][$relation] = $parId[$e[$relation . '_id']] ?? null;
                }
            }
        }
        return $equipements;
    }

    /**
     * Filtres communs ; un filtre absent, null ou vide n'est pas appliqué.
     *
     * « Dernier contrôle : plus d'un an » comprend les équipements jamais
     * contrôlés : ce sont, comme eux, des équipements à vérifier.
     *
     * @param array<int|string, array<string, mixed>> $equipements Équipements avec leurs relations
     * @param array{categorie?: mixed, epi?: mixed, en_service?: mixed, emplacement?: mixed, dernier_controle?: mixed} $filtres
     * @param string $aujourdhui Y-m-d
     * @return array<int|string, array<string, mixed>>
     */
    public static function filtrer(array $equipements, array $filtres, string $aujourdhui): array
    {
        $actif = static fn (string $nom): bool => ($filtres[$nom] ?? null) !== null && $filtres[$nom] !== '';
        $ilYAUnAn = date('Y-m-d', (int) strtotime($aujourdhui . ' -1 year'));

        return array_filter($equipements, static function (array $e) use ($filtres, $actif, $aujourdhui, $ilYAUnAn): bool {
            if (!empty($filtres['categorie']) && ($e['categorie_id'] ?? null) != $filtres['categorie']) {
                return false;
            }
            if ($actif('epi') && (!isset($e['categorie']['est_epi']) || $e['categorie']['est_epi'] != $filtres['epi'])) {
                return false;
            }
            if ($actif('en_service')) {
                $enService = !isset($e['date_fin_utilisation']) || $e['date_fin_utilisation'] > $aujourdhui;
                if (($filtres['en_service'] === 'oui' && !$enService) || ($filtres['en_service'] === 'non' && $enService)) {
                    return false;
                }
            }
            if ($actif('emplacement')) {
                $emplacement = $e['emplacement_id'] ?? null;
                if ($filtres['emplacement'] === 'null' ? $emplacement !== null : ($emplacement === null || $emplacement != $filtres['emplacement'])) {
                    return false;
                }
            }
            if ($actif('dernier_controle')) {
                $recent = !empty($e['date_dernier_controle']) && $e['date_dernier_controle'] >= $ilYAUnAn;
                if (($filtres['dernier_controle'] === self::PLUS_1_AN && $recent)
                    || ($filtres['dernier_controle'] === self::MOINS_1_AN && !$recent)
                ) {
                    return false;
                }
            }
            return true;
        });
    }

    /**
     * Équipements (ou lignes de contrôle) dont la référence ou le libellé
     * contient le texte, sans tenir compte des majuscules ni des accents.
     *
     * @param array<int|string, array<string, mixed>> $lignes
     * @return list<array<string, mixed>>
     */
    public static function rechercher(array $lignes, ?string $texte): array
    {
        return ListeReferentiel::rechercher($lignes, $texte === null ? null : trim($texte), ['reference', 'libelle']);
    }

    /**
     * Tri par référence, libellé, catégorie, date de fin d'utilisation ou
     * date du dernier contrôle ; autre valeur : ordre conservé.
     *
     * @param array<int|string, array<string, mixed>> $equipements
     * @return list<array<string, mixed>>
     */
    public static function trier(array $equipements, string $ordre, string $sens): array
    {
        $equipements = array_values($equipements);
        $cle = match ($ordre) {
            'reference', 'libelle' => static fn (array $e): string => (string) ($e[$ordre] ?? ''),
            'categorie' => static fn (array $e): string => (string) ($e['categorie']['libelle'] ?? ''),
            'date_fin' => static fn (array $e): string => (string) ($e['date_fin_utilisation'] ?? '9999-12-31'),
            'date_dernier_controle' => static fn (array $e): string => (string) ($e['date_dernier_controle'] ?? '1970-01-01'),
            default => null,
        };
        if ($cle !== null) {
            usort($equipements, static fn (array $a, array $b): int => $sens === 'asc'
                ? strcmp($cle($a), $cle($b))
                : strcmp($cle($b), $cle($a)));
        }
        return $equipements;
    }
}
