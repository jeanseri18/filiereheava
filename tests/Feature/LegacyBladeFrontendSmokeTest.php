<?php

namespace Tests\Feature;

use App\Models\Document;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LegacyBladeFrontendSmokeTest extends TestCase
{
    use RefreshDatabase;

    public function test_legacy_blade_routes_still_work_after_the_frontend_refactor(): void
    {
        $admin = $this->admin();

        $paths = [
            '/menu', '/dashboard', '/dashboardrh', '/personnel', '/documents',
            '/documents/create', '/archives', '/histories', '/services', '/share-groups',
            '/categories', '/courriers', '/users', '/users/create', '/document_rh/create',
            '/demandes', '/demandes_absence', '/attestations_conge/create', '/attestations_stage',
        ];

        foreach ($paths as $path) {
            $response = $this->actingAs($admin)->get($path)->assertSuccessful();
            if ($path !== '/menu') {
                $response->assertSee('workspace-sidebar');
            }
        }

        $this->get('/utilisateur')->assertRedirect(route('users.index'));
        $this->get('/admin')->assertRedirect(route('menu'));
        $this->get('/directions')->assertNotFound();
        $this->get('/directions/create')->assertNotFound();
    }

    public function test_legacy_sign_in_reaches_the_workspace_menu(): void
    {
        $admin = $this->admin();

        $this->get('/menu')->assertRedirect(route('login'));
        $this->from(route('login'))->post(route('login.submit'), [
            'email' => $admin->email,
            'password' => 'incorrect',
        ])->assertSessionHasErrors('email')->assertSessionHasInput('email', $admin->email);

        $this->post(route('login.submit'), [
            'email' => $admin->email,
            'password' => 'password123',
        ])->assertRedirect(route('menu'));

        $this->assertAuthenticatedAs($admin);
        $this->get(route('menu'))->assertSee('Gestion des documents')->assertSee('Ressources humaines');
    }

    public function test_document_index_shows_the_owners_unshared_document(): void
    {
        $admin = $this->admin();
        $document = Document::create([
            'nom' => 'Note de service',
            'file_url' => 'documents/note.pdf',
            'id_creator' => $admin->id,
            'type_doc' => 'document',
            'type_share' => 'public',
            'status' => Document::STATUS_AVAILABLE,
        ]);

        $this->actingAs($admin)->get(route('documents.index'))
            ->assertSuccessful()
            ->assertSee($document->nom)
            ->assertSee(route('documents.show', $document));
    }

    private function admin(): User
    {
        $service = Service::create(['nom' => 'Direction Générale']);

        return User::create([
            'nom' => 'Admin',
            'email' => 'admin@example.com',
            'password' => bcrypt('password123'),
            'role' => 'admin',
            'permissionrh' => 'rh',
            'id_service' => $service->id,
            'is_validator' => true,
            'status' => 'actif',
        ]);
    }
}
