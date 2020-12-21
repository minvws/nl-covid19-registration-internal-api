<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVaccinationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (env('APP_ENV') !== 'testing') {
            die('Migrations are for testing only!');
        }
        Schema::create('vaccinations', function (Blueprint $table) {
            $table->id();
            $table->text('registration')->after('id');
            $table->string('keyid_server');
            $table->string('keyid_client');
            $table->dateTime('synchronised_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (env('APP_ENV') !== 'testing') {
            die('Migrations are for testing only!');
        }
        Schema::dropIfExists('vaccinations');
    }
}
