<?php

namespace Tests\Feature;

use App\Models\Document;
use App\Models\DocumentFile;
use App\Models\DocumentLabelValue;
use App\Models\Service;
use App\Models\ShareGroup;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DocumentClassificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_manage_label_values_and_services(): void
    {
        $admin = $this->account('admin');
        $this->actingAs($admin)->get(route('document-labels.index'))->assertOk()->assertSee('2026');

        $project = $this->postJson(route('document-labels.store', 'project'), [
            'name' => '  Projet   pilote  ',
        ])->assertCreated()->assertJsonPath('name', 'Projet pilote')->json('id');

        $this->postJson(route('document-labels.store', 'project'), ['name' => 'Projet PILOTE'])
            ->assertUnprocessable()->assertJsonValidationErrors('name');

        $this->postJson(route('document-labels.store', 'year'), ['name' => '20266'])
            ->assertUnprocessable()->assertJsonValidationErrors('name');

        $this->patch(route('document-labels.update', ['project', $project]), ['name' => 'Projet renommé'])
            ->assertRedirect(route('document-labels.index', 'project'));
        $this->patch(route('document-labels.active', ['project', $project]), ['active' => 0])
            ->assertRedirect(route('document-labels.index', 'project'));
        $this->assertDatabaseHas('document_label_values', ['id' => $project, 'name' => 'Projet renommé', 'is_active' => false]);

        $serviceId = $this->postJson(route('document-labels.store', 'service'), ['name' => 'Équipe projet'])
            ->assertCreated()->json('id');
        $this->assertDatabaseHas('services', ['id' => $serviceId, 'nom' => 'Équipe projet', 'is_document_label_active' => true]);

        $this->actingAs($this->account())->postJson(route('document-labels.store', 'sector'), ['name' => 'Nord'])
            ->assertForbidden();
    }

    public function test_document_can_be_created_with_files_and_receive_more_later(): void
    {
        Storage::fake('local');
        $this->mock(NotificationService::class)->shouldIgnoreMissing();
        $user = $this->account();
        $fields = $this->fields($user);

        $this->actingAs($user)->post(route('documents.store'), $fields + [
            'files' => [UploadedFile::fake()->create('contrat.pdf', 12, 'application/pdf'), UploadedFile::fake()->image('illustration.jpg')],
        ])->assertSessionHasNoErrors()->assertRedirect();

        $document = Document::query()->firstOrFail();
        $this->assertSame($user->id, $document->id_creator);
        $this->assertSame(Document::STATUS_AVAILABLE, $document->status);
        $this->assertSame(2, $document->files()->count());
        $this->assertSame($fields['label_type_id'], $document->label_type_id);
        Storage::disk('local')->assertExists($document->files()->pluck('path')->all());

        $this->get(route('documents.show', $document))->assertOk()->assertSee('contrat.pdf')->assertSee('illustration.jpg');
        $this->post(route('documents.files.store', $document), [
            'files' => [UploadedFile::fake()->create('suivi.txt', 1, 'text/plain')],
        ])->assertRedirect(route('documents.show', $document));
        $this->assertSame(3, $document->files()->count());

        $file = $document->files()->first();
        $this->get(route('documents.files.show', [$document, $file]))->assertOk()->assertHeader('Content-Type', 'application/pdf');
        $this->get(route('documents.files.show', ['document' => $document, 'file' => $file, 'download' => 1]))->assertDownload('contrat.pdf');
        $this->actingAs($this->account())->get(route('documents.files.show', [$document, $file]))->assertForbidden();
    }

    public function test_labels_are_validated_by_category_and_disabled_values_are_preserved(): void
    {
        $this->mock(NotificationService::class)->shouldIgnoreMissing();
        $user = $this->account();
        $fields = $this->fields($user);

        $this->actingAs($user)->postJson(route('documents.store'), [
            'nom' => 'Sans classement',
            'type_share' => 'public',
        ])->assertUnprocessable()->assertJsonValidationErrors(['label_year_id', 'label_type_id', 'label_service_id']);

        $wrongCategory = array_replace($fields, ['label_type_id' => $fields['label_year_id']]);
        $this->postJson(route('documents.store'), $wrongCategory)->assertUnprocessable()->assertJsonValidationErrors('label_type_id');

        $this->post(route('documents.store'), $fields)->assertSessionHasNoErrors()->assertRedirect();
        $document = Document::query()->firstOrFail();
        $this->assertSame(0, $document->attachmentCount());

        DocumentLabelValue::query()->findOrFail($fields['label_type_id'])->update(['is_active' => false]);
        $this->postJson(route('documents.store'), $fields)->assertUnprocessable()->assertJsonValidationErrors('label_type_id');
        $this->get(route('documents.edit', $document))->assertOk()->assertSee('TDR');
        $this->put(route('documents.update', $document), $fields)->assertSessionHasNoErrors()->assertRedirect();
    }

    public function test_a_single_file_can_be_attached_to_an_editable_document_from_the_list(): void
    {
        Storage::fake('local');
        $owner = $this->account();
        $other = $this->account();
        $document = Document::create($this->fields($owner) + ['id_creator' => $owner->id]);
        $otherDocument = Document::create(array_replace($this->fields($other), [
            'id_creator' => $other->id,
            'nom' => 'Document d’un autre utilisateur',
        ]));

        $this->actingAs($owner)->get(route('documents.index'))->assertOk()
            ->assertSee(route('documents.create'))
            ->assertSee(route('documents.files.create'));
        $this->get(route('documents.create'))->assertOk()
            ->assertSee('multiple x-ref="input"', false);
        $this->get(route('documents.files.create'))->assertOk()
            ->assertSee($document->nom)
            ->assertDontSee($otherDocument->nom);

        $makeFile = fn (string $name) => UploadedFile::fake()->create($name, 1, 'text/plain');

        $this->from(route('documents.files.create'))->post(route('documents.files.attach'), [
            'document_id' => $document->id,
            'files' => [$makeFile('une.txt'), $makeFile('deux.txt')],
        ])->assertRedirect(route('documents.files.create'))->assertSessionHasErrors('files');
        $this->assertSame(0, $document->files()->count());

        $this->post(route('documents.files.attach'), [
            'document_id' => $otherDocument->id,
            'files' => [$makeFile('interdit.txt')],
        ])->assertForbidden();

        $this->post(route('documents.files.attach'), [
            'document_id' => $document->id,
            'files' => [$makeFile('annexe.txt')],
        ])->assertSessionHasNoErrors()->assertRedirect();
        $this->assertSame(['annexe.txt'], $document->files()->pluck('name')->all());
        $this->assertSame(0, $otherDocument->files()->count());
        $this->get(route('documents.files.detail', $document->files()->firstOrFail()))
            ->assertOk()->assertSee('Étiquettes héritées du dossier.');
    }

    public function test_an_independent_file_can_be_classified_filtered_and_moved_between_locations(): void
    {
        Storage::fake('local');
        $owner = $this->account();
        $other = $this->account();
        $folder = Document::create($this->fields($owner) + ['id_creator' => $owner->id]);
        $otherFolder = Document::create($this->fields($other) + ['id_creator' => $other->id]);
        $labels = collect($this->fields($owner))->only(['label_year_id', 'label_type_id', 'label_service_id'])->all();
        $labels['label_type_id'] = DocumentLabelValue::query()->where('name', 'Courrier')->value('id');

        $this->actingAs($owner)->postJson(route('documents.files.attach'), [
            'files' => [UploadedFile::fake()->create('sans-etiquettes.pdf', 12, 'application/pdf')],
        ])->assertUnprocessable()->assertJsonValidationErrors(array_keys($labels));

        $response = $this->post(route('documents.files.attach'), $labels + [
            'files' => [UploadedFile::fake()->create('independant.pdf', 12, 'application/pdf')],
        ])->assertSessionHasNoErrors();

        $file = DocumentFile::query()->where('name', 'independant.pdf')->firstOrFail();
        $response->assertRedirect(route('documents.files.detail', $file));
        $this->assertNull($file->document_id);
        $this->assertSame($owner->id, $file->id_creator);
        Storage::disk('local')->assertExists($file->path);
        $this->get(route('documents.files.detail', $file))->assertOk()->assertSee('Fichier indépendant')->assertSee('Courrier');

        $this->actingAs($other)->get(route('documents.files.index'))->assertOk()->assertDontSee($file->name);
        $this->get(route('documents.files.content', $file))->assertForbidden();

        $this->actingAs($owner)->get(route('documents.files.content', ['file' => $file, 'download' => 1]))->assertDownload($file->name);
        $this->put(route('documents.files.update', $file), $labels + ['document_id' => $otherFolder->id])->assertForbidden();
        $this->put(route('documents.files.update', $file), $labels + ['document_id' => $folder->id])->assertRedirect(route('documents.files.detail', $file));
        $this->get(route('documents.show', $folder))->assertOk()->assertSee($file->name);
        $this->get(route('documents.files.detail', $file))->assertOk()->assertSee('Fichier dans un dossier')->assertSee('Courrier');

        $folderType = $folder->label_type_id;
        $this->post(route('documents.files.store', $folder), [
            'files' => [UploadedFile::fake()->create('classe-par-dossier.pdf', 12, 'application/pdf')],
        ])->assertRedirect(route('documents.show', $folder));
        $this->get(route('documents.files.index', ['labels' => ['type' => [$folderType]]]), ['X-Document-Results' => '1'])
            ->assertOk()->assertSee('classe-par-dossier.pdf')->assertDontSee($file->name);
        $this->get(route('documents.files.index', ['labels' => ['type' => [$labels['label_type_id']]]]), ['X-Document-Results' => '1'])
            ->assertOk()->assertSee($file->name)->assertDontSee('classe-par-dossier.pdf');

        $this->put(route('documents.files.update', $file), $labels + ['document_id' => null])->assertRedirect(route('documents.files.detail', $file));
        $this->assertNull($file->fresh()->document_id);
    }

    public function test_admin_can_edit_and_delete_another_users_file(): void
    {
        $disk = Storage::fake('local');
        $owner = $this->account();
        $admin = $this->account('admin');
        $fields = $this->fields($owner);
        $folder = Document::create($fields + ['id_creator' => $owner->id]);
        $labels = collect($fields)->only(['label_year_id', 'label_type_id', 'label_service_id'])->all();

        $this->actingAs($owner)->post(route('documents.files.attach'), $labels + [
            'files' => [UploadedFile::fake()->create('a-supprimer.txt', 1, 'text/plain')],
        ])->assertSessionHasNoErrors()->assertRedirect();
        $file = DocumentFile::query()->where('name', 'a-supprimer.txt')->firstOrFail();
        $detail = route('documents.files.detail', $file);
        $edit = route('documents.files.edit', $file);
        $delete = route('documents.files.destroy', $file);

        $this->get($detail)->assertOk()->assertSee($edit)->assertDontSee('aria-label="Supprimer a-supprimer.txt"', false);
        $this->delete($delete)->assertForbidden();
        $disk->assertExists($file->path);

        $this->actingAs($admin)->get(route('documents.files.index'))->assertOk()
            ->assertSee($edit)->assertSee('aria-label="Supprimer a-supprimer.txt"', false);
        $this->get($edit)->assertOk();
        $labels['label_type_id'] = DocumentLabelValue::query()->where('name', 'Courrier')->value('id');
        $this->put(route('documents.files.update', $file), $labels + ['document_id' => $folder->id])
            ->assertSessionHasNoErrors()->assertRedirect($detail);
        $this->assertEquals($labels['label_type_id'], $file->fresh()->label_type_id);
        $this->assertEquals($folder->id, $file->fresh()->document_id);

        $this->post(route('documents.files.store', $folder), [
            'files' => [UploadedFile::fake()->create('a-garder.txt', 1, 'text/plain')],
        ])->assertRedirect();
        $sibling = $folder->files()->where('name', 'a-garder.txt')->firstOrFail();

        $this->get(route('documents.show', $folder))->assertOk()
            ->assertSee($edit)->assertSee('aria-label="Supprimer a-supprimer.txt"', false);
        $this->delete($delete)->assertRedirect(route('documents.show', $folder))->assertSessionHas('success');
        $this->assertSame([$sibling->id], $folder->files()->pluck('id')->all());
        $this->get($detail)->assertNotFound();
        $disk->assertMissing($file->path);
        $disk->assertExists($sibling->path);

        $this->put(route('documents.files.update', $sibling), $labels + ['document_id' => null])->assertRedirect();
        $this->delete(route('documents.files.destroy', $sibling))->assertRedirect(route('documents.files.index'));
        $this->assertModelMissing($sibling);
        $disk->assertMissing($sibling->path);
    }

    public function test_admin_can_remove_a_legacy_file_and_keep_its_folder(): void
    {
        $owner = $this->account();
        $path = 'documents/ancienne-piece.pdf';
        $disk = Storage::fake('public');
        $disk->put($path, '%PDF-1.4');
        $data = ['id_creator' => $owner->id, 'type_share' => 'privé', 'file_url' => $path];
        $folder = Document::create($data + ['nom' => 'Archives importées']);
        $otherFolder = Document::create($data + ['nom' => 'Autres archives']);
        $delete = route('documents.files.legacy.destroy', $folder);

        $this->actingAs($owner)->delete($delete)->assertForbidden();
        $this->actingAs($this->account('admin'))->get(route('documents.show', $folder))->assertOk()
            ->assertSee('aria-label="Supprimer ancienne-piece.pdf"', false);
        $this->delete($delete)->assertRedirect(route('documents.show', $folder));
        $this->assertNull($folder->fresh()->file_url);
        $disk->assertExists($path);
        $this->get(route('documents.files.legacy', $folder))->assertNotFound();

        $this->delete(route('documents.files.legacy.destroy', $otherFolder))->assertRedirect(route('documents.show', $otherFolder));
        $this->assertNull($otherFolder->fresh()->file_url);
        $disk->assertMissing($path);
    }

    public function test_filter_combinations_and_unclassified_view_include_existing_records(): void
    {
        $admin = $this->account('admin');
        $fields = $this->fields($admin);
        $project = DocumentLabelValue::query()->where('name', 'Agroforesterie')->value('id');
        $listing = DocumentLabelValue::query()->where('name', 'Listing')->value('id');

        Document::query()->create(array_replace($fields, [
            'id_creator' => $admin->id, 'nom' => 'Pépinières pilotes', 'label_project_id' => $project,
        ]));
        Document::query()->create(array_replace($fields, [
            'id_creator' => $admin->id, 'nom' => 'Registre du projet', 'label_project_id' => $listing,
        ]));
        $owner = $this->account();
        $legacy = Document::query()->create([
            'nom' => 'Dossier importé', 'type_share' => 'public', 'id_creator' => $owner->id, 'file_url' => 'documents/ancien.pdf',
        ]);

        $url = route('documents.index', ['labels' => ['type' => [$fields['label_type_id']], 'project' => [$project]]]);
        $this->actingAs($admin)->get($url, ['X-Document-Results' => '1'])
            ->assertOk()->assertSee('Pépinières pilotes')->assertDontSee('Registre du projet');
        $this->get(route('documents.unclassified'))->assertOk()->assertSee('Dossier importé');

        Storage::fake('public')->put($legacy->file_url, '%PDF-1.4');
        $this->get(route('documents.files.legacy', ['document' => $legacy, 'download' => 1]))->assertDownload('ancien.pdf');
    }

    public function test_independent_file_sharing_controls_listing_and_download_and_a_folder_takes_precedence(): void
    {
        Storage::fake('local');
        $owner = $this->account();
        $member = $this->account();
        $outsider = $this->account();
        $folder = Document::create($this->fields($owner) + ['id_creator' => $owner->id]);
        $group = ShareGroup::create(['nom' => 'Groupe des archives', 'id_user' => $owner->id]);
        $group->members()->attach($member->id);
        $labels = array_intersect_key($this->fields($owner), array_flip(['label_year_id', 'label_type_id', 'label_service_id']));

        $this->get(route('documents.files.create'))->assertRedirect(route('login'));
        $this->actingAs($owner)->get(route('documents.files.create'))->assertOk()->assertSee('Type de partage');
        $this->post(route('documents.files.attach'), $labels + [
            'type_share' => 'public',
            'files' => [UploadedFile::fake()->create('consignes.txt', 2, 'text/plain')],
        ])->assertSessionHasNoErrors()->assertRedirect();

        $file = DocumentFile::query()->where('name', 'consignes.txt')->firstOrFail();
        $detail = route('documents.files.detail', $file);
        $content = route('documents.files.content', $file);
        $update = route('documents.files.update', $file);
        $index = route('documents.files.index');

        $this->actingAs($outsider)->get($detail)->assertOk();
        $this->get($content)->assertDownload($file->name);
        $this->get($index)->assertSee($file->name);
        $this->get(route('documents.files.edit', $file))->assertForbidden();

        $this->actingAs($owner)->putJson($update, $labels + ['type_share' => 'groupe'])
            ->assertUnprocessable()->assertJsonValidationErrors('groups');
        $this->put($update, $labels + ['type_share' => 'groupe', 'groups' => [$group->id]])->assertRedirect($detail);
        $this->actingAs($member)->get($index)->assertSee($file->name);
        $this->get($content)->assertDownload($file->name);
        $this->actingAs($outsider)->get($index)->assertDontSee($file->name);
        $this->get($content)->assertForbidden();
        $this->post(route('share_groups.addMember', $group), ['id_user' => $outsider->id])->assertForbidden();
        $this->get($content)->assertForbidden();
        $this->actingAs($owner)->delete(route('share_groups.removeMember', [$group, $member]))->assertRedirect();
        $this->actingAs($member)->get($content)->assertForbidden();

        $this->actingAs($owner)->put($update, $labels + ['type_share' => 'privé', 'users' => [$member->id]])->assertRedirect($detail);
        $this->actingAs($member)->get($detail)->assertOk();
        $this->get($content)->assertDownload($file->name);
        $this->actingAs($outsider)->get($content)->assertForbidden();

        $this->actingAs($owner)->put($update, $labels + ['document_id' => $folder->id, 'type_share' => 'public'])
            ->assertRedirect($detail);
        $this->actingAs($member)->get($content)->assertForbidden();
        $this->actingAs($owner)->put($update, $labels + ['document_id' => null])->assertRedirect($detail);
        $this->assertSame('privé', $file->fresh()->type_share);
        $this->assertSame(0, $file->sharedUsers()->count());
        $this->assertSame(0, $file->sharedGroups()->count());
        $this->actingAs($member)->get($content)->assertForbidden();
    }

    public function test_archive_operations_no_longer_restore_or_accept_an_approval_status(): void
    {
        $owner = $this->account();
        $folder = Document::create($this->fields($owner) + ['id_creator' => $owner->id]);
        $folder->forceFill(['oldstatus' => 'soumis'])->save();

        $this->actingAs($owner)->post(route('archives.archive', $folder))->assertRedirect(route('archives.index'));
        $this->assertTrue($folder->fresh()->isArchived());
        $this->post(route('archives.unarchive', $folder))->assertRedirect(route('archives.index'));
        $this->assertSame(Document::STATUS_AVAILABLE, $folder->fresh()->status);
        $this->post("/documents/{$folder->id}/update-status", ['status' => 'soumis'])->assertNotFound();

        foreach (['en-attente', 'soumis', 'valide', 'rejete'] as $path) {
            $this->get('/documents/'.$path)->assertNotFound();
        }
        $this->get(route('documents.index'))->assertOk()->assertDontSee('Soumettre')->assertDontSee('Validés');
    }

    public function test_catalog_counts_respect_file_visibility_inherited_labels_and_pagination(): void
    {
        $owner = $this->account();
        $other = $this->account();
        $fields = $this->fields($owner);
        $folder = Document::create($fields + ['id_creator' => $owner->id]);
        $courrier = DocumentLabelValue::query()->where('name', 'Courrier')->value('id');
        $labels = array_intersect_key($fields, array_flip(['label_year_id', 'label_service_id']));

        DocumentFile::create([
            'document_id' => $folder->id, 'name' => 'Pièce héritée.txt', 'path' => 'inherited.txt', 'size' => 12,
        ]);
        for ($index = 1; $index <= 11; $index++) {
            DocumentFile::create($labels + [
                'id_creator' => $owner->id, 'label_type_id' => $courrier,
                'name' => "Courrier {$index}.txt", 'path' => "courrier-{$index}.txt", 'size' => 12,
            ]);
        }
        DocumentFile::create($labels + [
            'id_creator' => $other->id, 'label_type_id' => $courrier,
            'name' => 'Fichier confidentiel.txt', 'path' => 'private.txt', 'size' => 12,
        ]);

        $this->actingAs($owner)->get(route('documents.files.index', ['page' => 2]))
            ->assertOk()->assertSee('11 à 12 sur 12 fichiers')->assertSee('Pièce héritée.txt')->assertDontSee('Fichier confidentiel.txt');

        $filtered = $this->getJson(route('documents.files.index', ['labels' => ['type' => [$courrier]]]), [
            'X-Document-Results' => '1',
        ])->assertOk()->json();

        $this->assertSame(11, $filtered['totals']['documents.files.index']);
        $this->assertSame(11, $filtered['labelCounts']['year'][$labels['label_year_id']]);
        $this->assertSame(1, $filtered['labelCounts']['type'][$fields['label_type_id']]);
        $this->assertSame(11, $filtered['labelCounts']['type'][$courrier]);
        $this->assertStringContainsString('1 à 10 sur 11 fichiers', $filtered['html']);
    }

    private function account(string $role = 'user'): User
    {
        $service = Service::query()->firstOrCreate(['nom' => 'Service technique']);

        return User::query()->create([
            'nom' => 'Compte '.$role,
            'email' => fake()->unique()->safeEmail(),
            'password' => 'password123',
            'role' => $role,
            'permissionrh' => 'demandeur',
            'id_service' => $service->id,
            'status' => 'actif',
        ]);
    }

    private function fields(User $user): array
    {
        return [
            'nom' => 'TDR du projet',
            'type_share' => 'privé',
            'label_year_id' => DocumentLabelValue::query()->where('name', '2026')->value('id'),
            'label_type_id' => DocumentLabelValue::query()->where('name', 'TDR')->value('id'),
            'label_service_id' => $user->id_service,
        ];
    }
}
