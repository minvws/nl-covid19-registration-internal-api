<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AccountRequestTable extends Migration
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
        Schema::create('account_requests', function (Blueprint $table) {
            $table->id();
            $table->text('registration')->after('id');
            $table->string('keyid_server');
            $table->string('keyid_client');
            $table->dateTime('synchronised_at')->nullable();
            $table->boolean('synchronised')->default('false')->after('synchronised_at');
        });
        DB::statement('CREATE EXTENSION IF NOT EXISTS "uuid-ossp";');

        # Remove old pk
        DB::statement('ALTER TABLE account_requests DROP CONSTRAINT account_requests_pkey;');
        DB::statement('ALTER TABLE account_requests DROP COLUMN "id";');

        # Add uuid column and update current rows with uuid
        DB::statement('ALTER TABLE account_requests ADD COLUMN id UUID');
        DB::statement('ALTER TABLE account_requests ALTER COLUMN id SET DEFAULT uuid_generate_v4();');
        DB::statement('UPDATE account_requests SET id = gen_random_uuid();');

        # Set PK
        DB::statement('ALTER TABLE account_requests ADD PRIMARY KEY (id);');    }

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
        Schema::dropIfExists('account_requests');
    }
}
