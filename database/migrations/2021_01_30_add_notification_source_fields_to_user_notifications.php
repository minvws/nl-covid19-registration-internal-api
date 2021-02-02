<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class NotificationSourceFieldsToUserNotifications extends Migration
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
        Schema::table('user_notifications', function (Blueprint $table) {
            $table->text('source')->nullable();
            $table->text('source_row')->nullable();
            $table->text('source_filename')->nullable();
            $table->dateTime('source_submitted_at')->nullable();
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
        Schema::table('user_notifications', function (Blueprint $table) {
            $table->dropColumn('source');
            $table->dropColumn('source_row');
            $table->dropColumn('source_filename');
            $table->dropColumn('source_submitted_at');
        });
    }
}
