<?php

declare(strict_types=1);

namespace Epiclub\Domain;

use Epiclub\Engine\Traducteur;
use Epiclub\Enum\EquipementStatut;

/**
 * [2026-12-25] Ajout d'un équipement à un contrôle ouvert : règle unique
 * pour les trois entrées (bouton « Contrôler » de la fiche contrôle,
 * scanner intégré, QR code ouvert par l'appareil photo du téléphone).
 *
 *  - un matériel prêté n'est pas contrôlable avant son retour ;
 *  - un équipement n'a qu'une ligne par contrôle.
 */
final class AjoutControle
{
    /** Motif de refus, ou null si l'équipement peut être ajouté. */
    public static function refus(array $equipement): ?string
    {
        if ((int) ($equipement['statut'] ?? 0) === EquipementStatut::PRETE->value) {
            return Traducteur::t(
                '{reference} est prêté : il ne peut être contrôlé qu\'après son retour.',
                ['reference' => $equipement['reference'] ?? Traducteur::t('Cet équipement')]
            );
        }
        return null;
    }

    /**
     * Ajoute l'équipement (accepté par refus()) s'il n'est pas déjà dans
     * le contrôle.
     *
     * @return array{ligne_id: ?int, deja: bool} ligne_id null si la ligne n'a pas été retrouvée
     */
    public static function ajouter(ControleLigneManager $lignes, int $controleId, int $equipementId): array
    {
        $ligne = $lignes->findByControleAndEquipement($controleId, $equipementId);
        $deja = $ligne !== null;
        if (!$deja) {
            $lignes->addEquipement($controleId, $equipementId);
            $ligne = $lignes->findByControleAndEquipement($controleId, $equipementId);
        }
        return ['ligne_id' => isset($ligne['id']) ? (int) $ligne['id'] : null, 'deja' => $deja];
    }
}
