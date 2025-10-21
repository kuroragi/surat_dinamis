<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $data = [
            ["name" => "umum"],
            ["name" => "RT/RW"],
            ["name" => "LPMK"],
            ["name" => "FKK"],
            ["name" => "PKK"],
            ["name" => "jaringan perlindungan perempuan dan anak"],
            ["name" => "karang taruna"],
            ["name" => "BKM"],
            ["name" => "paguyuban pengurusan lansia"],
            ["name" => "kelompok siaga bencana"],
            ["name" => "pos pembina terpadu"],
            ["name" => "satgas penanganan stunting"],
            ["name" => "forum pos PAUD"],
            ["name" => "bank sampah kelurahan"],
            ["name" => "POSYANDU"],
        ];

        Category::insert($data);
    }
}
