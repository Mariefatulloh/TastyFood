<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('galleries', function (Blueprint $table) {
            // Menghapus kolom
            $table->dropColumn(['description', 'image_alt', 'order']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('galleries', function (Blueprint $table) {
            // Mengembalikan kolom
            // Pastikan tipe data dan atribut nullable sesuai dengan skema awal Anda!
            $table->text('description')->nullable()->after('image');
            $table->string('image_alt', 255)->nullable()->after('description');
            $table->integer('order')->default(0)->after('image_alt');
        });
    }
};
