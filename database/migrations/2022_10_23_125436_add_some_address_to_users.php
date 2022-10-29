<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSomeAddressToUsers extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('original_address')->nullable();
            $table->string('postal_code')->nullable();
            $table->string('parent_address')->nullable();
            $table->integer('parent_provinces_id')->nullable();
            $table->integer('parent_regencies_id')->nullable();
            $table->integer('parent_districts_id')->nullable();
            $table->string('parent_postal_code')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            //
        });
    }
}
