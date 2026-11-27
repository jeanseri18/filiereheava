<?php

use App\Enums\InventoryScope;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('inventory_items', 'scope')) {
            Schema::table('inventory_items', function (Blueprint $table) {
                $table->string('scope', 20)->default(InventoryScope::Review->value)->index();
            });
        }

        DB::transaction(function () {
            DB::table('inventory_items')->select('id', 'category', 'subcategory', 'designation', 'type_code')
                ->chunkById(250, function ($items) {
                    $scopes = $items->groupBy(fn ($item) => InventoryScope::fromEquipment((array) $item)->value);
                    foreach ($scopes as $scope => $group) {
                        DB::table('inventory_items')->whereIn('id', $group->pluck('id'))->update(['scope' => $scope]);
                    }
                });
        });
    }

    public function down(): void
    {
        Schema::table('inventory_items', function (Blueprint $table) {
            $table->dropIndex(['scope']);
            $table->dropColumn('scope');
        });
    }
};
