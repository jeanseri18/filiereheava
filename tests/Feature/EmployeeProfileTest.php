<?php

namespace Tests\Feature;

use App\Models\Service;
use App\Models\ShareGroup;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class EmployeeProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_employee_can_view_their_profile_and_edit_their_name(): void
    {
        $employee = $this->employee();
        $this->get(route('profile.edit'))->assertRedirect(route('login'));

        $this->actingAs($employee)->get(route('profile.edit'))->assertOk()
            ->assertSee('Matricule')
            ->assertSee('M-017')
            ->assertSee('Archiviste')
            ->assertSee('PAIE-042')
            ->assertSee('Service administratif')
            ->assertSee('Demandeur')
            ->assertSee($employee->email);

        $this->put(route('profile.update'), [
            'full_name' => 'Nouveau nom',
            'role' => 'admin',
            'permissionrh' => 'rh',
            'email' => 'autre@example.test',
            'numcnps' => 'Autre numéro',
        ])->assertRedirect(route('profile.edit'));

        $this->assertDatabaseHas('users', [
            'id' => $employee->id,
            'nom' => 'Nouveau nom',
            'role' => 'user',
            'permissionrh' => 'demandeur',
            'email' => $employee->email,
            'numcnps' => 'PAIE-042',
        ]);

        $this->get(route('users.edit', $employee))->assertForbidden();
        $this->put(route('users.update', $employee))->assertForbidden();
        $this->get(route('personnel.edit', $employee))->assertRedirect(route('profile.edit'));
        $this->put(route('personnel.update', $employee))->assertRedirect(route('dashboardrh'));
    }

    public function test_administrator_can_correct_an_employee_profile_from_user_management(): void
    {
        $employee = $this->employee();
        $admin = $this->employee(['email' => 'admin@example.test', 'role' => 'admin']);

        $this->actingAs($admin)->put(route('users.update', $employee), [
            'nom' => $employee->nom,
            'email' => $employee->email,
            'role' => 'user',
            'permissionrh' => 'demandeur',
            'fonction' => 'Responsable des archives',
            'matricule' => 'M-018',
            'numcnps' => 'PAIE-043',
            'id_service' => $employee->id_service,
            'status' => 'actif',
        ])->assertRedirect(route('users.index'));

        $this->actingAs($employee->refresh())->get(route('profile.edit'))->assertOk()
            ->assertSee('Responsable des archives')
            ->assertSee('M-018')
            ->assertSee('PAIE-043');
        $this->assertFalse((bool) $employee->is_validator);
    }

    public function test_only_administrators_can_open_employee_profiles_from_the_directory_and_groups(): void
    {
        $disk = Storage::fake('public');
        $employee = $this->employee(['file_url' => 'profile_photos/employee.png']);
        $admin = $this->employee(['email' => 'admin@example.test', 'role' => 'admin']);
        $disk->put($employee->file_url, 'Photo de profil de test');
        $group = ShareGroup::create(['nom' => 'Archives RH', 'id_user' => $admin->id]);
        $group->members()->attach($employee->id);

        $profile = route('users.show', $employee);
        $this->get($profile)->assertRedirect(route('login'));
        $this->actingAs($admin)->get(route('users.index'))->assertOk()->assertSee($profile)->assertSee('Voir le profil');
        $this->get($profile)->assertOk()
            ->assertSee($employee->email)
            ->assertSee('PAIE-042')
            ->assertSee('Modifier le compte')
            ->assertSee(asset('storage/'.$employee->file_url))
            ->assertDontSee('Mot de passe');
        $this->get(route('share_groups.index', ['search' => 'Archives']))->assertOk()
            ->assertSee('1 membre')->assertSee(asset('storage/'.$employee->file_url));
        $this->get(route('share_groups.show', $group))->assertOk()
            ->assertSee($profile)->assertSee(asset('storage/'.$employee->file_url))->assertSee($employee->fonction);

        $this->actingAs($employee)->get($profile)->assertForbidden();
        $this->get(route('share_groups.show', $group))->assertOk()->assertDontSee($profile)->assertSee('Mon profil');
    }

    public function test_administrator_can_create_an_account_using_the_new_form_fields(): void
    {
        $admin = $this->employee(['role' => 'admin']);
        $this->actingAs($admin)->post(route('users.store'), [
            'nom' => 'Stagiaire test',
            'email' => 'stagiaire@example.test',
            'password' => 'mot-de-passe-test',
            'role' => 'stagiaire',
            'permissionrh' => 'demandeur',
            'fonction' => 'Archiviste stagiaire',
            'matricule' => 'STA-017',
            'numcnps' => 'PAY-017',
            'id_service' => $admin->id_service,
            'status' => 'inactif',
            'is_validator' => '0',
        ])->assertSessionHasNoErrors()->assertRedirect(route('users.index'));

        $employee = User::query()->where('email', 'stagiaire@example.test')->firstOrFail();
        $this->assertSame('inactif', $employee->status);
        $this->assertTrue(Hash::check('mot-de-passe-test', $employee->password));
        $this->get(route('users.show', $employee))->assertOk()->assertSee('Stagiaire')->assertSee('Inactif');
    }

    public function test_group_manager_can_open_the_add_member_form_and_save_the_selection(): void
    {
        $owner = $this->employee();
        $candidate = $this->employee(['email' => 'candidate@example.test', 'nom' => 'Membre à ajouter']);
        $group = ShareGroup::create(['nom' => 'Équipe test', 'id_user' => $owner->id]);
        $page = route('share_groups.show', $group);
        $action = route('share_groups.addMember', $group);

        $this->actingAs($owner)->get($page)->assertOk()
            ->assertSee('aria-haspopup="dialog"', false)->assertSee('<dialog id="ajout-membre"', false)
            ->assertSee('role="combobox"', false)->assertSee('Rechercher par nom');
        $this->from($page)->post($action, ['id_user' => 999999])
            ->assertRedirect($page)->assertSessionHasErrors('id_user');
        $this->post($action, ['id_user' => $candidate->id])
            ->assertRedirect($page)->assertSessionHas('success', 'Membre ajouté au groupe.');

        $this->get($page)->assertOk()->assertSee('1 membre')->assertSee($candidate->nom);
        $this->assertSame(1, $group->members()->count());
    }

    public function test_employee_can_add_and_replace_their_photo(): void
    {
        $disk = Storage::fake('public');
        $employee = $this->employee(['file_url' => 'profile_photos/ancienne.jpg']);
        $disk->put($employee->file_url, 'Ancienne photo de test');

        $this->actingAs($employee)->from(route('profile.edit'))->post(route('profile.updatePhoto'), [
            'photo' => UploadedFile::fake()->create('document.pdf', 20),
        ])->assertSessionHasErrors('photo');
        $disk->assertExists($employee->file_url);

        $this->post(route('profile.updatePhoto'), [
            'photo' => UploadedFile::fake()->image('portrait.png')->size(2049),
        ])->assertSessionHasErrors('photo');
        $disk->assertExists($employee->file_url);

        $this->post(route('profile.updatePhoto'), [
            'photo' => UploadedFile::fake()->image('portrait.png', 96, 96),
        ])->assertRedirect(route('profile.edit'))->assertSessionHasNoErrors();

        $path = $employee->fresh()->file_url;
        $this->assertStringStartsWith('profile_photos/', $path);
        $disk->assertExists($path);
        $disk->assertMissing('profile_photos/ancienne.jpg');
        $this->actingAs($employee->refresh())->get(route('profile.edit'))
            ->assertOk()->assertSee(asset('storage/'.$path))->assertSee('Changer la photo');
    }

    public function test_employee_can_change_password_with_the_current_password_and_confirmation(): void
    {
        $employee = $this->employee();
        $this->actingAs($employee)->from(route('profile.edit'))->put(route('profile.updatePassword'), [
            'current_password' => 'incorrect',
            'password' => 'nouveau-mot-de-passe',
            'password_confirmation' => 'différent',
        ])->assertSessionHasErrors(['current_password', 'password']);
        $this->assertTrue(Hash::check('ancien-mot-de-passe', $employee->fresh()->password));

        $this->put(route('profile.updatePassword'), [
            'current_password' => 'ancien-mot-de-passe',
            'password' => 'nouveau-mot-de-passe',
            'password_confirmation' => 'nouveau-mot-de-passe',
        ])->assertRedirect(route('profile.edit'))->assertSessionHasNoErrors();
        $this->assertTrue(Hash::check('nouveau-mot-de-passe', $employee->fresh()->password));
    }

    private function employee(array $attributes = []): User
    {
        return User::create($attributes + [
            'nom' => 'Employée de vérification',
            'email' => 'employee@example.test',
            'password' => 'ancien-mot-de-passe',
            'role' => 'user',
            'permissionrh' => 'demandeur',
            'matricule' => 'M-017',
            'fonction' => 'Archiviste',
            'numcnps' => 'PAIE-042',
            'id_service' => Service::create(['nom' => 'Service administratif'])->id,
            'is_validator' => true,
            'status' => 'actif',
        ]);
    }
}
