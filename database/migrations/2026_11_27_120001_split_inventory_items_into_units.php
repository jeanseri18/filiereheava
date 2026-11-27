<?php

use App\Support\InventoryUnits;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('inventory_items', 'lot_quantity')) {
            Schema::table('inventory_items', function (Blueprint $table) {
                $table->unsignedInteger('lot_quantity')->nullable();
                $table->string('lot_serial_number')->nullable();
                $table->string('lot_registration')->nullable();
            });
        }

        DB::transaction(function () {
            DB::table('inventory_items')->where('quantity', '>', 1)->lockForUpdate()->chunkById(100, function ($items) {
                foreach ($items as $item) {
                    $first = InventoryUnits::first((array) $item);
                    DB::table('inventory_items')->where('id', $item->id)->update(Arr::only($first, [
                        'quantity', 'lot_quantity', 'lot_serial_number', 'lot_registration', 'serial_number', 'registration',
                    ]));
                    InventoryUnits::insertRemaining($first);
                }
            });
        }, 3);
    }

    public function down(): void
    {
        throw new LogicException('Les fiches individuelles peuvent avoir été modifiées depuis leur séparation. Restaure un instantané de l’inventaire si un retour aux lots est nécessaire.');
    }
};
