<?php

namespace Tests\Feature;

use App\Enums\InventoryScope;
use App\Models\InventoryItem;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;
use ZipArchive;

class InventoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_administrators_and_the_it_service_have_access_to_inventory(): void
    {
        $this->get(route('inventory.index'))->assertRedirect(route('login'));

        $this->actingAs($this->account('user', 'Service comptable'));
        $this->get(route('menu'))->assertOk()->assertDontSee(route('inventory.index'));
        $this->get(route('inventory.index'))->assertForbidden();
        $this->post(route('inventory.store'))->assertForbidden();
        $this->get(route('inventory.export'))->assertForbidden();

        $this->actingAs($this->account('user', 'Service Informatique'));
        $this->get(route('menu'))->assertOk()->assertSee(route('inventory.index'));
        $this->get(route('inventory.index'))->assertOk();
    }

    public function test_item_crud_sector_codes_and_filtered_export(): void
    {
        $this->actingAs($this->account());
        $data = [
            'sector_code' => 'BO05', 'type_code' => 'IMP', 'designation' => 'Imprimante de test',
            'category' => 'Matériel informatique', 'condition' => 'Bon',
            'serial_number' => 'TEST-007', 'notes' => '=2+2',
        ];

        $this->get(route('inventory.create'))->assertOk()->assertSee('Bongouanou');
        $this->postJson(route('inventory.store'), array_replace($data, ['sector_code' => 'BNG30']))
            ->assertUnprocessable()->assertJsonValidationErrors('sector_code');
        $this->postJson(route('inventory.store'), $data + ['quantity' => 2])
            ->assertUnprocessable()->assertJsonValidationErrors('quantity');
        $this->post(route('inventory.store'), $data)->assertSessionHasNoErrors()->assertRedirect();
        $item = InventoryItem::query()->firstOrFail();
        $suffix = $item->codeSuffix();
        $this->assertSame(1, $item->quantity);
        $this->get(route('inventory.show', $item))->assertOk()->assertSee('BO05IMP-'.$suffix)->assertSee('TEST-007');
        $this->get(route('inventory.edit', $item))->assertOk()->assertSee('Imprimante de test');

        $this->putJson(route('inventory.update', $item), $data + ['quantity' => 2])
            ->assertUnprocessable()->assertJsonValidationErrors('quantity');
        $this->put(route('inventory.update', $item), array_replace($data, ['sector_code' => 'bo08']))
            ->assertRedirect(route('inventory.show', $item));
        $this->assertSame('BO08IMP-'.$suffix, $item->fresh()->code());
        $this->get(route('inventory.index', ['q' => 'BO08IMP-'.$suffix]))->assertOk()->assertSee($item->designation);
        $this->get(route('inventory.index', ['q' => 'BO05IMP-'.$suffix]))->assertOk()->assertDontSee($item->designation);
        $this->get(route('inventory.index', ['sector_code' => 'BO05']))->assertOk()->assertDontSee($item->designation);
        $response = $this->get(route('inventory.export', ['sector_code' => 'BO08']))->assertDownload('inventaire-general.csv');
        $this->assertStringContainsString('BO08IMP-'.$suffix, $response->streamedContent());
        $this->assertStringContainsString("'=2+2", $response->streamedContent());

        $this->delete(route('inventory.destroy', $item))->assertRedirect(route('inventory.index'));
        $this->assertSoftDeleted($item);
        $this->get(route('inventory.show', $item))->assertNotFound();
    }

    public function test_general_inventory_keeps_all_equipment_and_filters_by_scope(): void
    {
        $this->actingAs($this->account());
        $common = ['sector_code' => 'AB01'];
        $phone = $common + ['designation' => 'Téléphone de test', 'type_code' => 'TFD', 'category' => 'Matériel de bureau'];
        $chair = $common + ['designation' => 'Chaise de test', 'category' => 'Matériel de bureau', 'subcategory' => 'Chaises ergonomiques'];
        $camera = $common + ['designation' => 'Caméra de test', 'category' => 'Installations techniques', 'subcategory' => 'Vidéosurveillance / sécurité'];

        foreach ([$phone, $chair, $camera] as $equipment) {
            $this->post(route('inventory.store'), $equipment)->assertSessionHasNoErrors()->assertRedirect();
        }
        $items = InventoryItem::all()->keyBy('designation');
        $this->assertSame(InventoryScope::It, $items[$phone['designation']]->scope);
        $this->assertSame(InventoryScope::Other, $items[$chair['designation']]->scope);
        $this->assertSame(InventoryScope::Review, $items[$camera['designation']]->scope);

        $this->get(route('inventory.index'))->assertOk()->assertSee('Inventaire général')
            ->assertSee($phone['designation'])->assertSee($chair['designation'])->assertSee($camera['designation']);
        $this->get(route('inventory.index', ['scope' => 'informatique', 'sector_code' => 'AB01']))->assertOk()
            ->assertSee($phone['designation'])->assertDontSee($chair['designation'])->assertDontSee($camera['designation']);
        $this->get(route('inventory.index', ['scope' => 'autres']))->assertOk()
            ->assertSee($chair['designation'])->assertDontSee($phone['designation']);

        $download = $this->get(route('inventory.export', ['scope' => 'autres']))->assertDownload('inventaire-general.csv')->streamedContent();
        $this->assertStringContainsString('Autres matériels', $download);
        $this->assertStringContainsString($chair['designation'], $download);
        $this->assertStringNotContainsString($phone['designation'], $download);

        $item = $items[$camera['designation']];
        $code = $item->code();
        $this->get(route('inventory.index', ['scope' => 'a-verifier']))->assertOk()->assertSee($item->designation);
        $this->put(route('inventory.update', $item), $camera + ['scope' => 'informatique'])
            ->assertRedirect(route('inventory.show', $item));
        $this->assertSame(InventoryScope::It, $item->fresh()->scope);
        $this->assertSame($code, $item->fresh()->code());
        $this->get(route('inventory.index', ['scope' => 'a-verifier']))->assertOk()->assertDontSee($item->designation);
    }

    public function test_existing_lots_are_split_without_assigning_a_shared_serial_number(): void
    {
        $lot = InventoryItem::create([
            'sector_code' => 'SO17', 'type_code' => 'ORB', 'designation' => 'Ordinateur de bureau',
            'category' => 'Matériel informatique', 'quantity' => 2, 'serial_number' => "SN01\nSN02", 'registration' => 'LOT-45',
        ]);
        $lot->forceFill(['source_key' => str_repeat('e', 64)])->save();

        $migration = require database_path('migrations/2026_11_27_120001_split_inventory_items_into_units.php');
        $migration->up();
        $migration->up();

        $items = InventoryItem::orderBy('id')->get();
        $this->assertCount(2, $items);
        $this->assertSame($lot->id, $items->first()->id);
        $this->assertSame([1, 1], $items->pluck('quantity')->all());
        $this->assertSame([2, 2], $items->pluck('lot_quantity')->all());
        $this->assertSame([null, null], $items->pluck('serial_number')->all());
        $this->assertSame(["SN01\nSN02", "SN01\nSN02"], $items->pluck('lot_serial_number')->all());
        $this->assertSame(['LOT-45', 'LOT-45'], $items->pluck('lot_registration')->all());
        $this->assertSame([str_repeat('e', 64), null], $items->pluck('source_key')->all());
        $codes = $items->map->code();
        $this->assertCount(2, $codes->unique());

        $this->actingAs($this->account())->get(route('inventory.index', ['q' => 'SO17ORB']))->assertOk()
            ->assertSee($codes[0])->assertSee($codes[1]);
        $this->get(route('inventory.index', ['q' => $codes[0]]))->assertOk()->assertSee($codes[0])->assertDontSee($codes[1]);
    }

    public function test_import_normalizes_sector_codes_preserves_rows_and_can_be_repeated(): void
    {
        $row = ['BONDOUKOU', 'Matériel informatique', 'Imprimantes', 'Imprimante A', '2', 'Bon', 'Équipe A', 'HP', '00123', 'INV-1', 'RAS', 'BNG30', 'IMP', 'BNG30IMP'];
        $table = [
            $row,
            array_replace($row, [0 => 'BONGOUANOU', 3 => 'Imprimante B', 4 => '', 8 => '00002']),
            $row,
            ['GRAND  BEREBY', 'Matériel informatique', 'Onduleurs', 'Onduleur', '1'],
            ['MEAGUI'],
        ];
        $this->actingAs($this->account());
        $import = route('inventory.import.store');

        $this->from(route('inventory.import.create'))->post($import, ['workbook' => $this->workbook($table)])
            ->assertRedirect(route('inventory.import.create'))->assertSessionHas('import-report.saved.created', 6)
            ->assertSessionHas('import-report.stats.corrected_sectors', 3);
        $this->get(route('inventory.import.create'))->assertOk()->assertSee('BNG30 → BO05')->assertSee('BNG30 → BO08');
        $this->assertSame(4, InventoryItem::query()->where('sector_code', 'BO05')->count());
        $item = InventoryItem::query()->where('sector_code', 'BO08')->firstOrFail();
        $this->assertNull($item->code());
        $this->assertSame('00002', $item->serial_number);
        $this->assertNull($item->quantity);
        $this->assertSame('BNG30IMP', $item->source_code);
        $this->get(route('inventory.index'))->assertOk()->assertSee($item->designation);
        $this->get(route('inventory.index', ['review' => 'quantity']))->assertOk()->assertSee($item->designation);
        $untyped = InventoryItem::query()->where('designation', 'Onduleur')->firstOrFail();
        $this->assertSame('GB10-'.$untyped->codeSuffix(), $untyped->code());
        $this->get(route('inventory.index', ['q' => $untyped->code()]))->assertOk()->assertSee($untyped->designation)->assertDontSee('Imprimante A');
        $this->delete(route('inventory.destroy', $item))->assertRedirect();

        $this->post(route('inventory.types.store'), ['code' => 'ond', 'name' => 'Onduleur'])->assertSessionHasNoErrors()->assertRedirect();
        $this->assertDatabaseHas('inventory_types', ['code' => 'OND']);
        $this->post($import, ['workbook' => $this->workbook($table)])
            ->assertSessionHas('import-report.saved.created', 0)->assertSessionHas('import-report.saved.skipped', 4);
        $this->assertSame(5, InventoryItem::query()->count());
        $this->assertSame(6, InventoryItem::withTrashed()->count());

        $this->post($import, ['workbook' => $this->workbook([$row, array_replace($row, [0 => 'INCONNU', 11 => 'XXX'])])])
            ->assertSessionHas('import-issue-count', 1);
        $this->assertSame(6, InventoryItem::withTrashed()->count());
    }

    private function account(string $role = 'admin', string $serviceName = 'Autre service'): User
    {
        $service = Service::query()->firstOrCreate(['nom' => $serviceName]);

        return User::query()->create([
            'nom' => 'Compte inventaire',
            'email' => fake()->unique()->safeEmail(),
            'password' => 'test-inventory',
            'role' => $role,
            'status' => 'actif',
            'permissionrh' => 'demandeur',
            'id_service' => $service->id,
        ]);
    }

    private function workbook(array $rows): UploadedFile
    {
        $headers = [
            'Secteur', 'Catégorie', 'Sous-catégorie', 'Désignation normalisée', 'Quantité', 'État',
            'Responsable', 'Marque / Modèle', 'N°SERIE', 'IMMATRICULATION', 'Observations',
            'CODE SECTEUR', 'CODE MAT', 'CODIFICATION',
        ];
        $xml = '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><sheetData>';
        foreach ([$headers, ...$rows] as $index => $row) {
            $line = $index + 1;
            $xml .= '<row r="'.$line.'">';
            foreach ($row as $column => $value) {
                $xml .= '<c r="'.chr(65 + $column).$line.'" t="inlineStr"><is><t>'
                    .htmlspecialchars($value, ENT_XML1).'</t></is></c>';
            }
            $xml .= '</row>';
        }
        $xml .= '</sheetData></worksheet>';

        $path = tempnam(sys_get_temp_dir(), 'inventory-test-');
        $zip = new ZipArchive;
        $this->assertTrue($zip->open($path, ZipArchive::OVERWRITE));
        $zip->addFromString('xl/worksheets/sheet1.xml', $xml);
        $zip->close();

        $file = UploadedFile::fake()->createWithContent('inventaire.xlsx', file_get_contents($path));
        unlink($path);

        return $file;
    }
}
