<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSynchronisedBoolToVaccinations extends Migration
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
        Schema::table('vaccinations', function (Blueprint $table) {
            $table->boolean('synchronised')->default('false')->after('synchronised_at');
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
        Schema::table('vaccinations', function (Blueprint $table) {
            $table->dropColumn('synchronised');
        });
    }
}
