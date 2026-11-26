<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hr_solutions', function (Blueprint $table) {
            $table->longText('description')->nullable();

            $table->string('icon_path')->nullable();

            $table->string('icon_key', 50)
                ->nullable()
                ->change();
        });
    }

    public function down(): void
    {
        // Sediakan ikon bawaan jika migrasi ini dibatalkan.
        DB::table('hr_solutions')
            ->whereNull('icon_key')
            ->update([
                'icon_key' => 'users',
            ]);

        Schema::table('hr_solutions', function (Blueprint $table) {
            $table->string('icon_key', 50)
                ->nullable(false)
                ->change();

            $table->dropColumn([
                'description',
                'icon_path',
            ]);
        });
    }
};