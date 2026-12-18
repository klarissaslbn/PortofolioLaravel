<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('project_skill', function (Blueprint $table) {
            $table->foreignId('project_id')
                ->constrained('projects')
                ->cascadeOnDelete();

            $table->foreignId('skill_id')
                ->constrained('skills')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('project_skill', function (Blueprint $table) {
            $table->dropForeign(['project_id']);
            $table->dropForeign(['skill_id']);

            $table->dropColumn(['project_id', 'skill_id']);
        });
    }
};
