<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('skills', 'level')) {
            Schema::table('skills', function (Blueprint $table) {
                $table->string('level', 12)->nullable();
            });
        }

        DB::table('skills')->whereNull('level')->update([
            'level' => DB::raw("CASE WHEN proficiency >= 90 THEN 'expert' WHEN proficiency >= 50 THEN 'intermediate' ELSE 'beginner' END"),
        ]);
    }

    public function down(): void
    {
        Schema::table('skills', function (Blueprint $table) {
            $table->dropColumn('level');
        });
    }
};
