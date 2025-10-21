<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLaporsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('lapors', function (Blueprint $table) {
            $table->id();
            $table->string('type', 255)->nullable();
            $table->string('title', 100)->nullable();
            $table->text('content')->nullable();
            $table->date('tgl_kejadian')->nullable();
            $table->string('lokasi_kejadian', 255)->nullable();
            $table->string('name', 100)->nullable();
            $table->string('category', 255)->nullable();
            $table->string('file', 255)->nullable();
            $table->string('is_secret', 5)->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('lapors');
    }
}
