<?php

use App\Models\Config;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDataPengumumanToTableConfigs extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('configs', function (Blueprint $table) {
            //
        });

        $item = [
            [
                'type' => 'pengumuman',
                'value' => 0
            ],
            [
                'type' => 'pengumuman_value',
                'value' => ''
            ],
        ];

        foreach ($item as $key => $i) {
            Config::create($i);
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('configs', function (Blueprint $table) {
            //
        });
    }
}
