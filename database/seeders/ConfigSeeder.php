<?php

namespace Database\Seeders;

use App\Models\Config;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ConfigSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            ['type' => 'name', 'value' => 'wesite kelurahan'],
            ['type' => 'logo', 'value' => 'assets/image/logo_with_text.png'],
            ['type' => 'slider1', 'value' => 'assets/image/slider-1.jpg'],
            ['type' => 'slider2', 'value' => 'assets/image/slider-2.jpg'],
            ['type' => 'poster1', 'value' => 'assets/image/about-1.jpg'],
            ['type' => 'poster2', 'value' => 'assets/image/about-2.jpg'],
            ['type' => 'judul_profil', 'value' => 'Selamat Datang Dikelurahan Aur Tajungkang Tangah Sawah'],
            ['type' => 'deskripsi_profil', 'value' => 'Kelurahan Aur Tajungkang Tengah Sawah berada di Kecamatan Guguk Panjang, Kota Bukittinggi, Provinsi Sumatra Barat. Luas: 0,69 kilometer persegi.'],
            ['type' => 'pendidikan_profil', 'value' => '<li>Taman Kanan-Kanak : 4 Unit</li>'],
            ['type' => 'kesehatan_profil', 'value' => '<li>puskesmas : 1 Unit</li>'],
        ];

        Config::insert($data);
    
        $user = User::where('email', 'admin@admin.com')->first();
        if(!$user){
            $item = [
                ['name' => 'administrator', 'email' => 'admin@admin.com', 'password' => Hash::make('adminadmin'), 'created_at' => now(), 'updated_at' => now()]
            ];
    
            User::insert($item);
        }

    }
}
