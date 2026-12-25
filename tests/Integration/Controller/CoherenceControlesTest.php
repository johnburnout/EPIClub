<?php

declare(strict_types=1);

namespace Epiclub\Tests\Integration\Controller;

/**
 * [2026-12-25] Non-régression des anomalies de la revue de cohérence de la
 * v3.1.1 : ajout à un contrôle, filtre « Dernier contrôle », date de
 * contrôle, recherche dans les lignes, remarques des journaux.
 */
final class CoherenceControlesTest extends AbstractControllerTestCase
{
    private \PDO $db;

    protected function setUp(): void
    {
        $config = require dirname(__DIR__, 3) . '/.env.local.php';
        $this->db = new \PDO(
            'mysql:host=' . $config['DB_HOST'] . ';dbname=' . $config['DB_NAME'] . ';charset=utf8mb4',
            $config['DB_USER'],
            $config['DB_PASS'],
            [\PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION, \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC]
        );
        $this->supprimerPrets();
        parent::setUp();
    }

    protected function tearDown(): void
    {
        $this->supprimerPrets();
        parent::tearDown();
    }

    // ==================================================================
    // Matériel prêté
    // ==================================================================

    public function testScanParAppareilPhotoRefuseUnMaterielPrete(): void
    {
        $controleId = $this->fixture->createControle($this->adminId(), 'TEST-COH');
        $id = $this->equipement('TEST-COH-PRETE');
        $this->preter($id);

        $reponse = $this->client->get("/qr/$id");

        self::assertNull($this->fixture->findControleLigne($controleId, $id), 'Un matériel prêté n\'est pas ajouté au contrôle.');
        $this->assertRedirectsTo("/equipements/equipement-$id", $reponse);
        $this->assertFlashContains('est prêté', $reponse);
    }

    public function testScanParAppareilPhotoAjouteUnMaterielDisponible(): void
    {
        $controleId = $this->fixture->createControle($this->adminId(), 'TEST-COH');
        $id = $this->equipement('TEST-COH-DISPO');

        $reponse = $this->client->get("/qr/$id");

        $ligne = $this->fixture->findControleLigne($controleId, $id);
        self::assertNotNull($ligne);
        $this->assertRedirectsTo("/admin/controles/update-ligne/{$ligne['id']}", $reponse);
    }

    /** Équipement ajouté au contrôle, puis prêté avant la clôture. */
    public function testClotureNeLevePasLeStatutPrete(): void
    {
        $controleId = $this->fixture->createControle($this->adminId(), 'TEST-COH');
        $id = $this->equipement('TEST-COH-CLOTURE');
        $this->fixture->createControleLigne($controleId, $id, 'controle_ok');
        $this->preter($id);

        $reponse = $this->client->post("/admin/controles/cloturer/$controleId", []);

        self::assertSame('cloture', $this->valeur("SELECT statut FROM controle WHERE id = $controleId"));
        self::assertSame(3, (int) $this->valeur("SELECT statut FROM club_equipement WHERE id = $id"), 'Le prêt court toujours.');
        $this->assertFlashContains('TEST-COH-CLOTURE', $reponse);
    }

    // ==================================================================
    // Double envoi, date du contrôle
    // ==================================================================

    public function testDoubleAjoutNeCreeQuUneLigne(): void
    {
        $controleId = $this->fixture->createControle($this->adminId(), 'TEST-COH');
        $id = $this->equipement('TEST-COH-DOUBLE');

        $premier = $this->client->post("/admin/controles/add-equipement/$controleId", ['equipement_id' => $id]);
        $second = $this->client->post("/admin/controles/add-equipement/$controleId", ['equipement_id' => $id]);

        self::assertSame(1, (int) $this->valeur("SELECT COUNT(*) FROM controle_ligne WHERE controle_id = $controleId"));
        self::assertSame($premier['headers']['location'], $second['headers']['location'], 'La même fiche contrôle s\'ouvre.');
    }

    public function testDateDeControleInvalideRefuseeSansPerdreLaSaisie(): void
    {
        $controleId = $this->fixture->createControle($this->adminId(), 'TEST-COH');
        $id = $this->equipement('TEST-COH-DATE');
        $ligneId = $this->fixture->createControleLigne($controleId, $id);

        foreach (['', 'pas-une-date', '2026-02-30T10:00'] as $date) {
            $reponse = $this->client->post("/admin/controles/update-ligne/$ligneId", [
                'statut' => 'controle_ok',
                'date_controle' => $date,
                'remarque' => 'Sangle vérifiée',
            ]);
            $this->assertPageContainsError('Date du contrôle invalide.', $reponse);
            self::assertStringContainsString('Sangle vérifiée', $reponse['body'], 'La remarque saisie est conservée.');
        }
        self::assertSame('a_controler', $this->valeur("SELECT statut FROM controle_ligne WHERE id = $ligneId"));
    }

    public function testDateDeControleDuFormulaireEnregistree(): void
    {
        $controleId = $this->fixture->createControle($this->adminId(), 'TEST-COH');
        $ligneId = $this->fixture->createControleLigne($controleId, $this->equipement('TEST-COH-DATE-OK'));

        $this->client->post("/admin/controles/update-ligne/$ligneId", [
            'statut' => 'controle_ok', 'date_controle' => '2026-03-15T10:30', 'remarque' => '',
        ]);

        self::assertSame('2026-03-15 10:30:00', $this->valeur("SELECT date_controle FROM controle_ligne WHERE id = $ligneId"));
    }

    // ==================================================================
    // Filtres et recherche
    // ==================================================================

    public function testFiltreDernierControleCorrespondASonLibelle(): void
    {
        $recent = $this->equipement('TEST-COH-RECENT', ['date_dernier_controle' => date('Y-m-d', strtotime('-10 days'))]);
        $ancien = $this->equipement('TEST-COH-ANCIEN', ['date_dernier_controle' => date('Y-m-d', strtotime('-3 years'))]);
        $jamais = $this->equipement('TEST-COH-JAMAIS');
        $controleId = $this->fixture->createControle($this->adminId(), 'TEST-COH');

        $attendus = [
            'plus_1_an' => [$recent => false, $ancien => true, $jamais => true],
            'moins_1_an' => [$recent => true, $ancien => false, $jamais => false],
        ];
        foreach ($attendus as $filtre => $equipements) {
            $liste = $this->client->get("/equipements?limit=100&q=TEST-COH&dernier_controle=$filtre")['body'];
            $fiche = $this->client->get("/admin/controles/edit/$controleId?limit=100&categorie={$this->categorieId}&dernier_controle=$filtre")['body'];
            foreach ($equipements as $id => $present) {
                self::assertSame($present, str_contains($liste, "/equipements/equipement-$id\""), "Liste, $filtre, équipement $id");
                self::assertSame($present, str_contains($fiche, "name=\"equipement_id\" value=\"$id\""), "Fiche contrôle, $filtre, équipement $id");
            }
        }
    }

    public function testRechercheSansTenirCompteDesAccentsNiDesMajuscules(): void
    {
        $controleId = $this->fixture->createControle($this->adminId(), 'TEST-COH');
        $id = $this->equipement('TEST-COH-ACCENT', ['libelle' => 'CÂBLE ÉLINGUE']);
        $ligneId = $this->fixture->createControleLigne($controleId, $id);

        foreach (['câble élingue', 'cable elingue'] as $texte) {
            $q = rawurlencode($texte);
            self::assertStringContainsString(
                "/admin/controles/update-ligne/$ligneId",
                $this->client->get("/admin/controles/edit/$controleId?lignes_search=$q")['body'],
                "Lignes du contrôle : $texte"
            );
            self::assertStringContainsString(
                "/equipements/equipement-$id\"",
                $this->client->get("/equipements?q=$q")['body'],
                "Liste des équipements : $texte"
            );
        }
    }

    // ==================================================================
    // Journaux
    // ==================================================================

    public function testJournalAfficheUneAncienneRemarqueEnClair(): void
    {
        $controleId = $this->fixture->createControle($this->adminId(), 'TEST-COH', 'cloture', 'Remarque générale en clair');
        $ligneId = $this->fixture->createControleLigne($controleId, $this->equipement('TEST-COH-JOURNAL'), 'controle_ok');
        $this->db->exec("UPDATE controle_ligne SET remarque = 'Remarque de ligne en clair' WHERE id = $ligneId");

        $page = $this->client->get("/journaux/$controleId")['body'];

        self::assertStringContainsString('Remarque générale en clair', $page);
        self::assertStringContainsString('Remarque de ligne en clair', $page);
        self::assertSame(200, $this->client->get("/journaux/pdf/$controleId")['status']);
    }

    // ==================================================================
    // Helpers
    // ==================================================================

    private ?int $acquisitionId = null;
    private ?int $categorieId = null;

    /** @param array<string, mixed> $champs Colonnes à modifier (noms écrits dans ce test) */
    private function equipement(string $reference, array $champs = []): int
    {
        $this->acquisitionId ??= $this->fixture->createDraftAcquisition('TEST-COH');
        $this->categorieId ??= $this->fixture->createCategorie('TEST-COH');
        $id = $this->fixture->createEquipement($this->acquisitionId, $this->categorieId, $reference, $reference);
        foreach ($champs as $colonne => $valeur) {
            $this->db->prepare("UPDATE club_equipement SET $colonne = ? WHERE id = ?")->execute([$valeur, $id]);
        }
        return $id;
    }

    private function preter(int $equipementId): void
    {
        $this->db->prepare(
            "INSERT INTO pret (emprunteur_nom, emprunteur_prenom, date_pret, date_retour_prevue, statut, cree_par)
             VALUES ('TEST-COH', 'Prêt', CURDATE(), CURDATE() + INTERVAL 7 DAY, 'en_cours', ?)"
        )->execute([$this->adminId()]);
        $pretId = (int) $this->db->lastInsertId();
        $this->db->exec("INSERT INTO pret_ligne (pret_id, equipement_id) VALUES ($pretId, $equipementId)");
        $this->db->exec("UPDATE club_equipement SET statut = 3 WHERE id = $equipementId");
    }

    private function supprimerPrets(): void
    {
        $this->db->exec("DELETE pl FROM pret_ligne pl JOIN pret p ON p.id = pl.pret_id WHERE p.emprunteur_nom = 'TEST-COH'");
        $this->db->exec("DELETE FROM pret WHERE emprunteur_nom = 'TEST-COH'");
    }

    private function valeur(string $sql): mixed
    {
        return $this->db->query($sql)->fetchColumn();
    }
}
