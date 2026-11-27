<?php

use App\Support\InventoryReference;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventory_sectors', function (Blueprint $table) {
            $table->string('code', 5)->primary();
            $table->string('name', 100);
        });

        Schema::create('inventory_types', function (Blueprint $table) {
            $table->string('code', 10)->primary();
            $table->string('name', 100);
        });

        Schema::create('inventory_items', function (Blueprint $table) {
            $table->id();
            $table->string('sector_code', 5)->index();
            $table->string('type_code', 10)->nullable()->index();
            $table->foreign('sector_code')->references('code')->on('inventory_sectors')->restrictOnDelete();
            $table->foreign('type_code')->references('code')->on('inventory_types')->restrictOnDelete();
            $table->string('designation');
            $table->string('category', 100)->index();
            $table->string('subcategory', 100)->nullable();
            $table->unsignedInteger('quantity')->nullable();
            $table->string('condition', 100)->nullable()->index();
            $table->string('custodian')->nullable();
            $table->string('brand_model')->nullable();
            $table->string('serial_number')->nullable();
            $table->string('registration')->nullable();
            $table->text('notes')->nullable();
            $table->string('source_key', 64)->nullable()->unique();
            $table->string('source_name')->nullable();
            $table->unsignedInteger('source_row')->nullable();
            $table->string('source_sector_code')->nullable();
            $table->string('source_type_code')->nullable();
            $table->string('source_code')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        foreach (['inventory_sectors' => InventoryReference::SECTORS, 'inventory_types' => InventoryReference::TYPES] as $table => $entries) {
            foreach ($entries as $code => $name) {
                DB::table($table)->insert(['code' => $code, 'name' => $name]);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('inventory_items');
        Schema::dropIfExists('inventory_types');
        Schema::dropIfExists('inventory_sectors');
    }
};
