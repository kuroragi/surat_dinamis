<?php

use App\Models\Structur;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeDataStructursInTableStructurs extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('structurs', function (Blueprint $table) {
            //
        });

        $kepala = Structur::where('jabatan', 'Kepala Seksi Pemerintahan, Ketentraman, Ketertiban Umum Dan Hubungan Masyarakat')->first();
        $kepala->jabatan = "Kepala Seksi Pembangunan";
        $kepala->save();

        $seksi = Structur::where('jabatan', 'Kepala Seksi Pembangunan, Pemberdayaan Masyarakat Dan Ekonomi')->first();
        $seksi->jabatan = "Kepala Seksi Pemberdayaan Masyarakat dan Ekonomi";
        $seksi->save();


    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('structurs', function (Blueprint $table) {
            //
        });
    }
}
