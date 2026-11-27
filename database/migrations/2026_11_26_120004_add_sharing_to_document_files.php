<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('document_files', function (Blueprint $table) {
            $table->enum('type_share', ['public', 'privé', 'groupe'])->default('privé');
        });

        Schema::create('document_file_user', function (Blueprint $table) {
            $table->foreignId('document_file_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->primary(['document_file_id', 'user_id']);
        });

        Schema::create('document_file_share_group', function (Blueprint $table) {
            $table->foreignId('document_file_id')->constrained()->cascadeOnDelete();
            $table->foreignId('share_group_id')->constrained()->cascadeOnDelete();
            $table->primary(['document_file_id', 'share_group_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('document_file_share_group');
        Schema::dropIfExists('document_file_user');

        Schema::table('document_files', function (Blueprint $table) {
            $table->dropColumn('type_share');
        });
    }
};
