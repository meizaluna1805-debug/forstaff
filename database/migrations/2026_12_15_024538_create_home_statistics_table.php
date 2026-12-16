<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('home_statistics', function (Blueprint $table) {
            $table->id();
            $table->string('label', 100);
            $table->string('value', 50);
            $table->string('description', 255)->nullable();
            $table->string('icon_key', 50)->default('building-office');
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        $timestamp = now();

        DB::table('home_statistics')->insert([
            [
                'label' => 'Perusahaan',
                'value' => '500+',
                'description' => 'Menggunakan Forstaff',
                'icon_key' => 'building-office',
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
            [
                'label' => 'Karyawan',
                'value' => '50,000+',
                'description' => 'Terkelola melalui Forstaff',
                'icon_key' => 'users',
                'sort_order' => 2,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
            [
                'label' => 'Tingkat Kepuasan',
                'value' => '99%',
                'description' => 'Pelanggan Forstaff',
                'icon_key' => 'check-circle',
                'sort_order' => 3,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('home_statistics');
    }
};