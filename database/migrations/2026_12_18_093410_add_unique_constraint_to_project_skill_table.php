<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('project_skill', function (Blueprint $table) {

            $table->unique(
                ['project_id', 'skill_id'],
                'project_skill_unique'
            );

        });
    }

    public function down(): void
    {
        Schema::table('project_skill', function (Blueprint $table) {

            $table->dropUnique('project_skill_unique');

        });
    }
};