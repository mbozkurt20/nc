<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUserDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('user_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users');
            $table->string('country')->nullable();
            $table->string("countryCode")->nullable();
            $table->string('region')->nullable();
            $table->string('regionName')->nullable();
            $table->string('zip')->nullable();
            $table->string('ip_address')->nullable();
            $table->string('instagram')->nullable();
            $table->string('facebook')->nullable();
            $table->string('medium')->nullable();
            $table->string('github')->nullable();
            $table->string('twitter')->nullable();
            $table->text('linkedin')->nullable();
            $table->longText('about')->nullable();
            $table->timestamps();
            $table->softDeletes();

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('user_details');
    }
}
