<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\ServiceEnvoiSm;
use App\Models\CompteSm;
use App\Services\SmsService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class SmsServiceTest extends TestCase
{
    use RefreshDatabase;

    protected $smsService;
    protected $compte1;
    protected $compte2;
    protected $service1;

    protected function setUp(): void
    {
        parent::setUp();

        $this->smsService = app(SmsService::class);

        // Créer des comptes SMS de test
        $this->compte1 = CompteSm::create([
            'libelle' => 'INFOBIP',
            'idsender' => 'SOGEMAD-CA',
            'login' => 'test_user',
            'password' => 'test_pass',
            'base_url' => 'https://api.infobip.com',
            'methode' => 1
        ]);

        $this->compte2 = CompteSm::create([
            'libelle' => 'MONDIAL_SMS',
            'idsender' => 'SOGEMAD',
            'login' => 'test_user2',
            'password' => 'test_pass2',
            'base_url' => 'https://api.mondialsms.com',
            'methode' => 3
        ]);

        // Créer un service de test
        $this->service1 = ServiceEnvoiSm::create([
            'nom_service' => 'test_service',
            'idcompte' => $this->compte1->id
        ]);
    }

    /** @test */
    public function test_peut_recuperer_service_par_nom()
    {
        $info = $this->smsService->getInfoDistributeurService('test_service');

        $this->assertNotNull($info);
        $this->assertEquals('test_service', $info['service_nom']);
        $this->assertEquals('INFOBIP', $info['compte_libelle']);
    }

    /** @test */
    public function test_peut_changer_distributeur_service()
    {
        $resultat = $this->smsService->changerDistributeurService('test_service', $this->compte2->id);

        $this->assertTrue($resultat);

        // Vérifier que le changement a été effectué
        $service = ServiceEnvoiSm::where('nom_service', 'test_service')->first();
        $this->assertEquals($this->compte2->id, $service->idcompte);
    }

    /** @test */
    public function test_peut_lister_services_et_distributeurs()
    {
        $liste = $this->smsService->listerServicesEtDistributeurs();

        $this->assertIsArray($liste);
        $this->assertCount(1, $liste);
        $this->assertEquals('test_service', $liste[0]['service_nom']);
        $this->assertEquals('INFOBIP', $liste[0]['compte_libelle']);
    }

    /** @test */
    public function test_cache_est_utilise()
    {
        // Premier appel - doit créer le cache
        $info1 = $this->smsService->getInfoDistributeurService('test_service');

        // Modifier en base directement
        $this->service1->idcompte = $this->compte2->id;
        $this->service1->save();

        // Deuxième appel - doit utiliser le cache (ancien compte)
        $info2 = $this->smsService->getInfoDistributeurService('test_service');

        // Le cache doit retourner l'ancienne valeur
        $this->assertEquals('INFOBIP', $info2['compte_libelle']);

        // Vider le cache
        $this->smsService->viderCache();

        // Troisième appel - doit récupérer la nouvelle valeur
        $info3 = $this->smsService->getInfoDistributeurService('test_service');

        $this->assertEquals('MONDIAL_SMS', $info3['compte_libelle']);
    }

    /** @test */
    public function test_relation_eloquent_service_compte()
    {
        $service = ServiceEnvoiSm::find($this->service1->id);

        $this->assertInstanceOf(CompteSm::class, $service->compte);
        $this->assertEquals('INFOBIP', $service->compte->libelle);
    }

    /** @test */
    public function test_relation_eloquent_compte_services()
    {
        $compte = CompteSm::find($this->compte1->id);

        $this->assertCount(1, $compte->services);
        $this->assertEquals('test_service', $compte->services->first()->nom_service);
    }

    /** @test */
    public function test_compte_est_utilise()
    {
        $compte1 = CompteSm::find($this->compte1->id);
        $compte2 = CompteSm::find($this->compte2->id);

        $this->assertTrue($compte1->estUtilise());
        $this->assertFalse($compte2->estUtilise());
    }

    /** @test */
    public function test_peut_obtenir_noms_services_pour_compte()
    {
        $compte = CompteSm::find($this->compte1->id);
        $noms = $compte->getNomServices();

        $this->assertIsArray($noms);
        $this->assertContains('test_service', $noms);
    }

    /** @test */
    public function test_erreur_si_service_inexistant()
    {
        $info = $this->smsService->getInfoDistributeurService('service_inexistant');

        $this->assertNull($info);
    }

    /** @test */
    public function test_erreur_si_compte_inexistant()
    {
        $resultat = $this->smsService->changerDistributeurService('test_service', 9999);

        $this->assertFalse($resultat);
    }

    /** @test */
    public function test_peut_vider_cache()
    {
        // Créer le cache
        $this->smsService->getInfoDistributeurService('test_service');

        // Vider le cache
        $this->smsService->viderCache();

        // Vérifier que le cache a été vidé
        $cacheKey = "sms_service_test_service";
        $this->assertNull(Cache::get($cacheKey));
    }

    /** @test */
    public function test_fonction_helper_envoyer_sms_par_service()
    {
        // Note: Ce test ne fera pas d'envoi réel, juste vérifier que la fonction existe
        $this->assertTrue(function_exists('envoyer_sms_par_service'));
    }

    /** @test */
    public function test_envoi_sms_temporairement_desactive()
    {
        $this->assertFalse($this->smsService->envoyerParService(
            'test_service',
            '0700000000',
            'Message de test'
        ));
        $this->assertFalse(executer_envoi(
            'test_user',
            'test_pass',
            'SOGEMAD-CA',
            'Message de test',
            'https://api.infobip.com',
            '0700000000',
            1
        ));
    }

    /** @test */
    public function test_peut_creer_service_via_api()
    {
        $response = $this->postJson('/service-sms/creer', [
            'nom_service' => 'nouveau_service',
            'idcompte' => $this->compte1->id
        ]);

        $response->assertStatus(201)
            ->assertJson([
                'success' => true
            ]);

        $this->assertDatabaseHas('service_envoi_sms', [
            'nom_service' => 'nouveau_service',
            'idcompte' => $this->compte1->id
        ]);
    }

    /** @test */
    public function test_peut_lister_services_via_api()
    {
        $response = $this->getJson('/service-sms/list');

        $response->assertStatus(200)
            ->assertJson([
                'success' => true
            ])
            ->assertJsonStructure([
                'success',
                'data' => [
                    '*' => [
                        'service_id',
                        'service_nom',
                        'compte_id',
                        'compte_libelle'
                    ]
                ]
            ]);
    }

    /** @test */
    public function test_peut_changer_distributeur_via_api()
    {
        $response = $this->postJson('/service-sms/changer-distributeur', [
            'service_nom' => 'test_service',
            'id_compte' => $this->compte2->id
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true
            ]);

        $this->assertDatabaseHas('service_envoi_sms', [
            'nom_service' => 'test_service',
            'idcompte' => $this->compte2->id
        ]);
    }

    /** @test */
    public function test_validation_creation_service()
    {
        // Nom de service manquant
        $response = $this->postJson('/service-sms/creer', [
            'idcompte' => $this->compte1->id
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['nom_service']);

        // ID compte manquant
        $response = $this->postJson('/service-sms/creer', [
            'nom_service' => 'nouveau_service'
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['idcompte']);

        // Nom de service en double
        $response = $this->postJson('/service-sms/creer', [
            'nom_service' => 'test_service',
            'idcompte' => $this->compte1->id
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['nom_service']);
    }

    /** @test */
    public function test_validation_changement_distributeur()
    {
        // Service nom manquant
        $response = $this->postJson('/service-sms/changer-distributeur', [
            'id_compte' => $this->compte2->id
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['service_nom']);

        // ID compte manquant
        $response = $this->postJson('/service-sms/changer-distributeur', [
            'service_nom' => 'test_service'
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['id_compte']);

        // ID compte inexistant
        $response = $this->postJson('/service-sms/changer-distributeur', [
            'service_nom' => 'test_service',
            'id_compte' => 9999
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['id_compte']);
    }

    /** @test */
    public function test_peut_obtenir_distributeurs_via_api()
    {
        $response = $this->getJson('/service-sms/distributeurs/list');

        $response->assertStatus(200)
            ->assertJson([
                'success' => true
            ])
            ->assertJsonStructure([
                'success',
                'data' => [
                    '*' => [
                        'id',
                        'libelle',
                        'idsender',
                        'base_url',
                        'methode',
                        'est_utilise',
                        'services'
                    ]
                ]
            ]);
    }

    /** @test */
    public function test_peut_vider_cache_via_api()
    {
        $response = $this->postJson('/service-sms/vider-cache');

        $response->assertStatus(200)
            ->assertJson([
                'success' => true
            ]);
    }
}
