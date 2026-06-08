<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Location;

class LocationSeeder extends Seeder
{
    public function run()
    {
        Location::create([
            'name' => 'Tasty Food Restaurant',
            'address' => 'Jl. Contoh Alamat No. 123, Jakarta Selatan, Indonesia 12345',
            'phone' => '+62 123 4567 890',
            'email' => 'info@tastyfood.com',
            'google_maps_link' => 'https://maps.app.goo.gl/56Nd33Zgr1D9Jyov6',
            'map_image' => null,
            'operational_hours' => "Senin - Jumat: 08:00 - 17:00\nSabtu: 08:00 - 15:00\nMinggu: Tutup",
            'is_active' => true,
        ]);
    }
}
