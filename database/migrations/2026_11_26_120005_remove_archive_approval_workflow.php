<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('documents')->where('status', '!=', 'archivé')->update(['status' => 'validé']);

        Schema::table('documents', function (Blueprint $table) {
            $table->enum('status', ['validé', 'archivé'])->default('validé')->change();
        });
    }

    public function down(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            $table->enum('status', ['ajouté', 'soumis', 'en attente', 'validé', 'rejeté', 'archivé'])
                ->default('en attente')->change();
        });
    }
};
