<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('document_label_values', function (Blueprint $table) {
            $table->id();
            $table->string('category', 16);
            $table->string('name');
            $table->string('normalized_name');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->unique(['category', 'normalized_name']);
        });

        Schema::table('services', function (Blueprint $table) {
            $table->boolean('is_document_label_active')->default(true);
        });

        Schema::table('documents', function (Blueprint $table) {
            foreach (['year', 'type', 'project', 'sector'] as $category) {
                $table->foreignId('label_'.$category.'_id')->nullable()->constrained('document_label_values')->restrictOnDelete();
            }

            $table->foreignId('label_service_id')->nullable()->constrained('services')->restrictOnDelete();
        });

        $now = now();
        foreach ([
            'year' => ['2026'],
            'type' => ['TDR', 'Courrier', 'Note de service'],
            'project' => ['Graine', 'Listing', 'Agroforesterie'],
        ] as $category => $names) {
            DB::table('document_label_values')->insert(array_map(fn (string $name) => [
                'category' => $category,
                'name' => $name,
                'normalized_name' => Str::lower($name),
                'created_at' => $now,
                'updated_at' => $now,
            ], $names));
        }
    }

    public function down(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            foreach (['year', 'type', 'project', 'sector', 'service'] as $category) {
                $table->dropConstrainedForeignId('label_'.$category.'_id');
            }
        });

        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn('is_document_label_active');
        });

        Schema::dropIfExists('document_label_values');
    }
};
