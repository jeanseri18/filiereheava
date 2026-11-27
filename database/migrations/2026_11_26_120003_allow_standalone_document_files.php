<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('document_files', function (Blueprint $table) {
            $table->dropForeign(['document_id']);
        });

        Schema::table('document_files', function (Blueprint $table) {
            $table->unsignedBigInteger('document_id')->nullable()->change();
            $table->foreignId('id_creator')->nullable()->constrained('users')->nullOnDelete();
            foreach (['year', 'type', 'project', 'sector'] as $category) {
                $table->foreignId('label_'.$category.'_id')->nullable()->constrained('document_label_values')->restrictOnDelete();
            }
            $table->foreignId('label_service_id')->nullable()->constrained('services')->restrictOnDelete();
        });

        Schema::table('document_files', function (Blueprint $table) {
            $table->foreign('document_id')->references('id')->on('documents')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        if (DB::table('document_files')->whereNull('document_id')->exists()) {
            throw new RuntimeException('Rattachez les fichiers indépendants à un dossier avant de revenir à cette version.');
        }

        Schema::table('document_files', function (Blueprint $table) {
            $table->dropForeign(['document_id']);
            foreach (['year', 'type', 'project', 'sector', 'service'] as $category) {
                $table->dropConstrainedForeignId('label_'.$category.'_id');
            }
            $table->dropConstrainedForeignId('id_creator');
        });

        Schema::table('document_files', function (Blueprint $table) {
            $table->unsignedBigInteger('document_id')->nullable(false)->change();
        });

        Schema::table('document_files', function (Blueprint $table) {
            $table->foreign('document_id')->references('id')->on('documents')->cascadeOnDelete();
        });
    }
};
