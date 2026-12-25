<?php

declare(strict_types=1);

namespace Epiclub\Tests\Unit\Controller;

use Epiclub\Controller\ControleController;

use Epiclub\Domain\ControleLigneManager;
use Epiclub\Domain\ControleManager;
use Epiclub\Domain\EquipementManager;
use Epiclub\Engine\Session;
use Epiclub\Tests\Unit\Controller\Support\TestableControleController;
use Epiclub\Tests\Unit\Controller\Support\TestableControleControllerBuilder;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Session\Storage\MockArraySessionStorage;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * Tests unitaires des handlers d'ControleController (issue #35).
 *
 * ⚠️ Périmètre : seuls les scénarios qui échouent AVANT tout appel BDD
 * sont testés ici (whitelist du statut). Les scénarios nominaux et les
 * erreurs BDD restent couverts par la suite Integration.
 */
final class ControleControllerHandlersTest extends TestCase
{
    // ==================================================================
    // updateLigne — whitelist du statut (commit 2)
    // ==================================================================

    public function testUpdateLigneRejectsInvalidStatut(): void
    {
        $ligneManager = $this->getMockBuilder(ControleLigneManager::class)
            ->disableOriginalConstructor()
            ->getMock();
        $ligneManager->method('findId')->willReturn([
            'id' => 10,
            'controle_id' => 5,
            'equipement_id' => 42,
            'statut' => 'a_controler',
        ]);
        // ⚠️ save() NE DOIT PAS être appelé si le statut est invalide
        $ligneManager->expects(self::never())->method('save');

        $controleManager = $this->getMockBuilder(ControleManager::class)
            ->disableOriginalConstructor()
            ->getMock();
        $controleManager->method('findId')->willReturn([
            'id' => 5,
            'statut' => 'ouvert',
            'controleur_id' => 42,
            'date_debut' => date('Y-m-d H:i:s'),
        ]);

        $controller = $this->makeControllerWith(
            controleManager: $controleManager,
            controleLigneManager: $ligneManager,
        );

        $request = $this->makePostRequest([
            'id'            => '10',
            'statut'        => 'hacked',
            'remarque'      => 'test',
            'date_controle' => '2026-01-01 10:00:00',
        ]);

        $result = $controller->updateLigne($request);

        self::assertInstanceOf(RedirectResponse::class, $result);
        self::assertSame(
            '/admin/controles/edit/5',
            $result->headers->get('Location')
        );
    }

    public function testUpdateLigneAcceptsValidStatut(): void
    {
        $ligneManager = $this->getMockBuilder(ControleLigneManager::class)
            ->disableOriginalConstructor()
            ->getMock();
        $ligneManager->method('findId')->willReturn([
            'id' => 10,
            'controle_id' => 5,
            'equipement_id' => 42,
            'statut' => 'a_controler',
        ]);
        // ⚠️ save() DOIT être appelé une fois avec le statut whitelisté
        $ligneManager->expects(self::once())
            ->method('save')
            ->with(self::callback(static function (array $ligne) {
                return $ligne['statut'] === 'controle_ok';
            }))
            ->willReturn(true);

        $controleManager = $this->getMockBuilder(ControleManager::class)
            ->disableOriginalConstructor()
            ->getMock();
        $controleManager->method('findId')->willReturn([
            'id' => 5,
            'statut' => 'ouvert',
            'controleur_id' => 42,
            'date_debut' => date('Y-m-d H:i:s'),
        ]);

        $equipementManager = $this->getMockBuilder(EquipementManager::class)
            ->disableOriginalConstructor()
            ->getMock();
        $equipementManager->method('findId')->willReturn([
            'id' => 42,
            'controle_en_cours' => 0,
        ]);
        $equipementManager->expects(self::once())->method('save');

        $controller = $this->makeControllerWith(
            controleManager: $controleManager,
            controleLigneManager: $ligneManager,
            equipementManager: $equipementManager,
        );

        $request = $this->makePostRequest([
            'id'            => '10',
            'statut'        => 'controle_ok',
            'remarque'      => 'test',
            'date_controle' => '2026-01-01 10:00:00',
        ]);

        $result = $controller->updateLigne($request);

        self::assertInstanceOf(RedirectResponse::class, $result);
        self::assertSame(
            '/admin/controles/edit/5',
            $result->headers->get('Location')
        );
    }

    public function testUpdateLigneRejectsEmptyStatut(): void
    {
        $ligneManager = $this->getMockBuilder(ControleLigneManager::class)
            ->disableOriginalConstructor()
            ->getMock();
        $ligneManager->method('findId')->willReturn([
            'id' => 10,
            'controle_id' => 5,
            'equipement_id' => 42,
            'statut' => 'a_controler',
        ]);
        $ligneManager->expects(self::never())->method('save');

        $controleManager = $this->getMockBuilder(ControleManager::class)
            ->disableOriginalConstructor()
            ->getMock();
        $controleManager->method('findId')->willReturn([
            'id' => 5,
            'statut' => 'ouvert',
            'controleur_id' => 42,
            'date_debut' => date('Y-m-d H:i:s'),
        ]);

        $controller = $this->makeControllerWith(
            controleManager: $controleManager,
            controleLigneManager: $ligneManager,
        );

        $request = $this->makePostRequest([
            'id'     => '10',
            'statut' => '',  // ← vide
        ]);

        $result = $controller->updateLigne($request);

        self::assertInstanceOf(RedirectResponse::class, $result);
        self::assertSame(
            '/admin/controles/edit/5',
            $result->headers->get('Location')
        );
    }
    
    /**
     * [2026-10-20] Fiche contrôle ouverte depuis le scanner : après
     * enregistrement, retour au scanner pour enchaîner les scans.
     */
    public function testUpdateLigneDepuisLeScannerRevientAuScanner(): void
    {
        $ligneManager = $this->getMockBuilder(ControleLigneManager::class)
            ->disableOriginalConstructor()
            ->getMock();
        $ligneManager->method('findId')->willReturn([
            'id' => 10, 'controle_id' => 5, 'equipement_id' => 42, 'statut' => 'a_controler',
        ]);
        $ligneManager->expects(self::once())->method('save');

        $controleManager = $this->getMockBuilder(ControleManager::class)
            ->disableOriginalConstructor()
            ->getMock();
        $controleManager->method('findId')->willReturn([
            'id' => 5, 'statut' => 'ouvert', 'controleur_id' => 42, 'date_debut' => date('Y-m-d H:i:s'),
        ]);

        $equipementManager = $this->getMockBuilder(EquipementManager::class)
            ->disableOriginalConstructor()
            ->getMock();
        $equipementManager->method('findId')->willReturn(['id' => 42, 'reference' => '26CAS042']);

        $controller = $this->makeControllerWith(
            controleManager: $controleManager,
            controleLigneManager: $ligneManager,
            equipementManager: $equipementManager,
        );

        $request = Request::create('/admin/controles/update-ligne/10?retour=scanner', 'POST', [
            'id' => '10', 'statut' => 'controle_ok', 'date_controle' => '2026-10-20T10:00', 'csrf_token' => 'test-csrf-token',
        ]);

        $result = $controller->updateLigne($request);

        self::assertInstanceOf(RedirectResponse::class, $result);
        self::assertSame('/controles/scanner', $result->headers->get('Location'));
    }

    // ==================================================================
    // cloturer — switch exhaustif sur ControleLigneStatut (commit 3)
    // ==================================================================
    
    public function testCloturerLogsUnexpectedStatutAndSkipsEquipementStatut(): void
    {
        $controleManager = $this->getMockBuilder(ControleManager::class)
        ->disableOriginalConstructor()
        ->getMock();
        $controleManager->method('findId')->willReturn([
            'id'               => 5,
            'statut'           => 'ouvert',
            'controleur_id'    => 42,
            'date_debut'       => date('Y-m-d H:i:s'),
            'hash_remarques'   => null,
        ]);
        $controleManager->expects(self::once())->method('save');
        
        $ligneManager = $this->getMockBuilder(ControleLigneManager::class)
        ->disableOriginalConstructor()
        ->getMock();
        $ligneManager->method('findByControle')->willReturn([
            [
                'id'            => 10,
                'controle_id'   => 5,
                'equipement_id' => 42,
                'statut'        => 'inconnu',   // ← HORS ENUM
                'remarque'      => '',
            ],
        ]);
        // Pas de remarque non vide → pas de save de ligne
        
        $equipementManager = $this->getMockBuilder(EquipementManager::class)
        ->disableOriginalConstructor()
        ->getMock();
        $equipementManager->method('findId')->willReturn([
            'id'                => 42,
            'statut'            => 0,           // ← valeur initiale
            'controle_en_cours' => 1,
        ]);
        // ⚠️ statut DOIT rester 0, controle_en_cours DOIT passer à 0
        $equipementManager->expects(self::once())
        ->method('save')
        ->with(self::callback(static function (array $e) {
            return (int) $e['statut'] === 0
            && (int) $e['controle_en_cours'] === 0;
        }));
        
        $controller = $this->makeControllerWith(
        controleManager: $controleManager,
        controleLigneManager: $ligneManager,
        equipementManager: $equipementManager,
        );
        
        $request = $this->makePostRequest([
            'id' => '5',
        ]);
        
        $result = $controller->cloturer($request);
        
    self::assertInstanceOf(RedirectResponse::class, $result);
    self::assertSame(
            '/admin/controles',
            $result->headers->get('Location')
        );
    }
    
    /** [2026-12-26] Erreur en cours de clôture : tout est annulé, avec un message. */
    public function testCloturerAnnuleToutEnCasDErreur(): void
    {
        $controleManager = $this->getMockBuilder(ControleManager::class)->disableOriginalConstructor()->getMock();
        $controleManager->method('findId')->willReturn([
            'id' => 5, 'statut' => 'ouvert', 'controleur_id' => 42,
            'date_debut' => date('Y-m-d H:i:s'), 'hash_remarques' => null,
        ]);
        $controleManager->expects(self::once())->method('beginTransaction');
        $controleManager->expects(self::once())->method('rollBack');
        $controleManager->expects(self::never())->method('commit');

        $ligneManager = $this->getMockBuilder(ControleLigneManager::class)->disableOriginalConstructor()->getMock();
        $ligneManager->method('findByControle')->willReturn([
            ['id' => 10, 'controle_id' => 5, 'equipement_id' => 42, 'statut' => 'controle_ok', 'remarque' => ''],
        ]);
        $equipementManager = $this->getMockBuilder(EquipementManager::class)->disableOriginalConstructor()->getMock();
        $equipementManager->method('findId')->willReturn(['id' => 42, 'statut' => 0]);
        $equipementManager->method('save')->willThrowException(new \PDOException('DB down'));
        $session = $this->makeSession();

        $result = $this->makeControllerWith(
            controleManager: $controleManager,
            controleLigneManager: $ligneManager,
            equipementManager: $equipementManager,
            session: $session,
        )->cloturer($this->makePostRequest(['id' => '5']));

        self::assertSame('/admin/controles/edit/5', $result->headers->get('Location'));
        self::assertStringContainsString('rien n\'a été enregistré', $session->getFlashBag()->peek('error')[0]);
        self::assertSame([], $session->getFlashBag()->peek('success'));
    }

    /**
    * @return array<string, array{0:string, 1:int}>
    */
    public static function statutMappingProvider(): array
    {
        return [
            'hors_service → 2' => ['hors_service', 2],
            // [Prêt de matériel — migration 016]
            'egare → 4'        => ['egare', 4],
            'controle_ko → 1'  => ['controle_ko', 1],
            'controle_ok → 0'  => ['controle_ok', 0],
        ];
    }
    
    #[DataProvider('statutMappingProvider')]
    public function testCloturerMapsStatutToEquipementStatut(
        string $statutLigne,
        int $expectedEquipementStatut,
    ): void {
        $controleManager = $this->getMockBuilder(ControleManager::class)
        ->disableOriginalConstructor()
        ->getMock();
        $controleManager->method('findId')->willReturn([
            'id'               => 5,
            'statut'           => 'ouvert',
            'controleur_id'    => 42,
            'date_debut'       => date('Y-m-d H:i:s'),
            'hash_remarques'   => null,
        ]);
        $controleManager->expects(self::once())->method('save');
        
        $ligneManager = $this->getMockBuilder(ControleLigneManager::class)
        ->disableOriginalConstructor()
        ->getMock();
        $ligneManager->method('findByControle')->willReturn([
            [
                'id'            => 10,
                'controle_id'   => 5,
                'equipement_id' => 42,
                'statut'        => $statutLigne,
                'remarque'      => '',
            ],
        ]);
        
        $equipementManager = $this->getMockBuilder(EquipementManager::class)
        ->disableOriginalConstructor()
        ->getMock();
        $equipementManager->method('findId')->willReturn([
            'id'                => 42,
            'statut'            => 0,
            'controle_en_cours' => 1,
        ]);
        $equipementManager->expects(self::once())
        ->method('save')
        ->with(self::callback(static function (array $e) use ($expectedEquipementStatut) {
            return (int) $e['statut'] === $expectedEquipementStatut
            && (int) $e['controle_en_cours'] === 0
            // [migration 017] date_egare posée pour « Égaré », effacée sinon
            && ($expectedEquipementStatut === 4 ? !empty($e['date_egare']) : array_key_exists('date_egare', $e) && $e['date_egare'] === null)
            // [migration 019] date du dernier contrôle : équipement vérifié
            // (sans date de ligne : jour de la clôture), pas s'il est égaré
            && ($expectedEquipementStatut === 4
                ? !array_key_exists('date_dernier_controle', $e)
                : ($e['date_dernier_controle'] ?? null) === date('Y-m-d'));
        }));
        
        $controller = $this->makeControllerWith(
        controleManager: $controleManager,
        controleLigneManager: $ligneManager,
        equipementManager: $equipementManager,
        );
        
        $request = $this->makePostRequest([
            'id' => '5',
        ]);
        
        $result = $controller->cloturer($request);
        
    self::assertInstanceOf(RedirectResponse::class, $result);
    self::assertSame(
            '/admin/controles',
            $result->headers->get('Location')
        );
    }

    /** [migration 019] Date de vérification d'une ligne de contrôle. */
    public function testDateVerification(): void
    {
        self::assertSame('2026-10-12', ControleController::dateVerification(['date_controle' => '2026-10-12 14:30:00']));
        self::assertSame(date('Y-m-d'), ControleController::dateVerification(['date_controle' => null]));
        self::assertSame(date('Y-m-d'), ControleController::dateVerification(['date_controle' => '0000-00-00 00:00:00']));
    }

    // ==================================================================
    // addEquipement — ouverture de la fiche contrôle après ajout
    // ==================================================================

    public function testAddEquipementRedirectsToLigneForm(): void
    {
        $controleManager = $this->getMockBuilder(ControleManager::class)
            ->disableOriginalConstructor()
            ->getMock();
        $controleManager->method('findId')->willReturn([
            'id'            => 5,
            'statut'        => 'ouvert',
            'controleur_id' => 42,
            'date_debut'    => date('Y-m-d H:i:s'),
        ]);

        $ligneManager = $this->getMockBuilder(ControleLigneManager::class)
            ->disableOriginalConstructor()
            ->getMock();
        // Ligne absente, puis ajoutée une seule fois et retrouvée.
        $ligneManager->method('findByControleAndEquipement')->willReturnOnConsecutiveCalls(null, ['id' => 123]);
        $ligneManager->expects(self::once())->method('addEquipement')->with(5, 42)->willReturn(true);

        $equipementManager = $this->getMockBuilder(EquipementManager::class)
            ->disableOriginalConstructor()
            ->getMock();
        $equipementManager->method('findId')->willReturn(['id' => 42, 'reference' => '26CAS042', 'statut' => 0]);

        $controller = $this->makeControllerWith(
            controleManager: $controleManager,
            controleLigneManager: $ligneManager,
            equipementManager: $equipementManager,
        );

        $request = $this->makePostRequest([
            'controle_id'   => '5',
            'equipement_id' => '42',
        ]);

        $result = $controller->addEquipement($request);

        self::assertInstanceOf(RedirectResponse::class, $result);
        // La fiche contrôle de l'équipement ajouté doit s'ouvrir
        self::assertSame(
            '/admin/controles/update-ligne/123',
            $result->headers->get('Location')
        );
    }

    public function testAddEquipementFallsBackToControleEditWhenNoLigneId(): void
    {
        $controleManager = $this->getMockBuilder(ControleManager::class)
            ->disableOriginalConstructor()
            ->getMock();
        $controleManager->method('findId')->willReturn([
            'id'            => 5,
            'statut'        => 'ouvert',
            'controleur_id' => 42,
            'date_debut'    => date('Y-m-d H:i:s'),
        ]);

        $ligneManager = $this->getMockBuilder(ControleLigneManager::class)
            ->disableOriginalConstructor()
            ->getMock();
        // Ligne non retrouvée → repli sur la page du contrôle
        $ligneManager->method('findByControleAndEquipement')->willReturn(null);

        $equipementManager = $this->getMockBuilder(EquipementManager::class)
            ->disableOriginalConstructor()
            ->getMock();
        $equipementManager->method('findId')->willReturn(['id' => 42, 'reference' => '26CAS042', 'statut' => 0]);

        $controller = $this->makeControllerWith(
            controleManager: $controleManager,
            controleLigneManager: $ligneManager,
            equipementManager: $equipementManager,
        );

        $request = $this->makePostRequest([
            'controle_id'   => '5',
            'equipement_id' => '42',
        ]);

        $result = $controller->addEquipement($request);

        self::assertInstanceOf(RedirectResponse::class, $result);
        self::assertSame(
            '/admin/controles/edit/5',
            $result->headers->get('Location')
        );
    }

    // ==================================================================
    // Helpers
    // ==================================================================

    /**
     * Construit un contrôleur avec les mocks fournis.
     * Les paramètres null sont remplacés par des mocks silencieux du builder.
     */
    private function makeControllerWith(
        ?ControleManager $controleManager = null,
        ?ControleLigneManager $controleLigneManager = null,
        ?EquipementManager $equipementManager = null,
        ?Session $session = null,
    ): TestableControleController {
        $session ??= $this->makeSession();

        $builder = (new TestableControleControllerBuilder($this))
            ->withSession($session);

        if ($controleManager !== null) {
            $builder->withControleManager($controleManager);
        }
        if ($controleLigneManager !== null) {
            $builder->withControleLigneManager($controleLigneManager);
        }
        if ($equipementManager !== null) {
            $builder->withEquipementManager($equipementManager);
        }

        return $builder->build();
    }

    private function makeSession(): Session
    {
        $session = new Session(new MockArraySessionStorage());
        // ⚠️ user['id'] = 42 → propriétaire du contrôle (controleur_id = 42)
        //    user['role'] = ROLE_CONTROLLEUR → passe deniAccessUnlessGranted()
        //    user['controle_en_cours_id'] = null → évite un warning PHP 8
        //       à la fin de cloturer() quand il compare avec l'id clôturé
        $session->set('user', [
            'id'                     => 42,
            'username'               => 'controleur',
            'role'                   => 'ROLE_CONTROLLEUR',
            'controle_en_cours_id'   => null,
        ]);
        $session->set('csrf_token', 'test-csrf-token');
        return $session;
    }

    /**
    * @param array<string,mixed> $post
    */
    private function makePostRequest(array $post): Request
    {
        // ⚠️ Le token CSRF doit correspondre à celui setté dans makeSession()
        $post['csrf_token'] = $post['csrf_token'] ?? 'test-csrf-token';
        
        return Request::create(
            '/admin/controles/edit',
            'POST',
            $post,
        );
    }
    
    public function testUpdateLigneTruncatesLongRemarque(): void
    {
        $longRemarque = str_repeat('x', 3000); // > 2000
        
        $ligneManager = $this->getMockBuilder(ControleLigneManager::class)
        ->disableOriginalConstructor()
        ->getMock();
        $ligneManager->method('findId')->willReturn([
            'id' => 10,
            'controle_id' => 5,
            'equipement_id' => 42,
            'statut' => 'a_controler',
        ]);
        // ⚠️ save() DOIT être appelé avec remarque tronquée à 2000 chars
        $ligneManager->expects(self::once())
        ->method('save')
        ->with(self::callback(static function (array $l) {
            return mb_strlen($l['remarque']) === 2000;
        }))
        ->willReturn(true);
        
        $controleManager = $this->getMockBuilder(ControleManager::class)
        ->disableOriginalConstructor()
        ->getMock();
        $controleManager->method('findId')->willReturn([
            'id' => 5,
            'statut' => 'ouvert',
            'controleur_id' => 42,
            'date_debut' => date('Y-m-d H:i:s'),
        ]);
        
        $equipementManager = $this->getMockBuilder(EquipementManager::class)
        ->disableOriginalConstructor()
        ->getMock();
        $equipementManager->method('findId')->willReturn([
            'id' => 42,
            'controle_en_cours' => 0,
        ]);
        $equipementManager->expects(self::once())->method('save');
        
        $controller = $this->makeControllerWith(
        controleManager: $controleManager,
        controleLigneManager: $ligneManager,
        equipementManager: $equipementManager,
        );
        
        $request = $this->makePostRequest([
            'id'            => '10',
            'statut'        => 'controle_ok',
            'remarque'      => $longRemarque,
            'date_controle' => '2026-01-01 10:00:00',
        ]);
        
        $controller->updateLigne($request);
    }
}