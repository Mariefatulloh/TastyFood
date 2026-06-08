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
        Schema::table('locations', function (Blueprint $table) {
            $table->dropColumn([
                'address',
                'phone',
                'email',
                'google_maps_link',
                'map_image',
                'operational_hours'
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('locations', function (Blueprint $table) {
            // Menambahkan kembali kolom yang dihapus jika rollback
            $table->text('address')->nullable()->after('name');
            $table->string('phone', 20)->nullable()->after('address');
            $table->string('email', 100)->nullable()->after('phone');
            $table->text('google_maps_link')->nullable()->after('email');
            $table->string('map_image')->nullable()->after('google_maps_link');
            $table->text('operational_hours')->nullable()->after('map_image');
        });
    }
};
