<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

use App\Models\Event;
use App\Models\Monument;

class MonumentAndEventSeeder extends Seeder
{
    
    public function run(): void
    {
        $merlion = Monument::create([
            'name' => 'Singapore monuments',
            'origin_region'=> 'Kec.kartoharjo, Kota Madiun',
            'history_description'=> 'Patung Merlion adalah ikon terkenal dari Singapura yang berbentuk makhluk mitos dengan kepala singa dan badan ikan. Patung utama di Merlion Park berdiri setinggi 8,6 meter, memiliki berat 70 ton, dan menyemburkan air menghadap ke Marina Bay. Tempat ini buka 24 jam dan gratis untuk dikunjungi',
            'image_url' =>'https://encrypted-tbn3.gstatic.com/images?q=tbn:ANd9GcR7Sj71ieXtDBE1WX-7e92TP76hyX6WKSj6Ym06P2RQwpvfL6g1',
            'latitude' =>-7.625165139504281, 
            'longitude'=> 111.52072682524062,
            'average_rating'=> 4.80,
            'total_likes'=> 120,
        ]);

        $balai_kota = Monument::create([
            'name' => 'Singapore monuments',
            'origin_region'=> 'Kec.kartoharjo, Kota Madiun',
            'history_description'=> 'Patung Merlion adalah ikon terkenal dari Singapura yang berbentuk makhluk mitos dengan kepala singa dan badan ikan. Patung utama di Merlion Park berdiri setinggi 8,6 meter, memiliki berat 70 ton, dan menyemburkan air menghadap ke Marina Bay. Tempat ini buka 24 jam dan gratis untuk dikunjungi',
            'image_url' =>'https://encrypted-tbn3.gstatic.com/images?q=tbn:ANd9GcR7Sj71ieXtDBE1WX-7e92TP76hyX6WKSj6Ym06P2RQwpvfL6g1',
            'latitude' =>-7.625165139504281, 
            'longitude'=> 111.52072682524062,
            'average_rating'=> 4.80,
            'total_likes'=> 120,
        ]);

        // 3. Banner Event
        Event::create([
            'monument_id' => $merlion->id,
            'title' => 'Madiun Night Carnival & Culinary Festival',
            'banner_image' => 'https://via.placeholder.com/800x400.png?text=Festival+Madiun',
            'location_name' => 'Kawasan Pahlawan Street Center',
            'latitude' => -7.62583300,
            'longitude' => 111.52250000,
            'start_date' => now(),
            'end_date' => now()->addDays(7),
            'description' => 'Saksikan kemeriahan parade busana daerah, pertunjukan seni tradisional, dan puluhan stan kuliner khas Madiun!',
        ]);
    }
}
