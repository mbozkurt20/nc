<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('user_adult_information', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users');
            $table->string('me');
            $table->json('skills');
            $table->string('map')->nullable();
            $table->string('background');
            $table->string('about')->nullable();
            $table->string('resume')->nullable();
            $table->string('blog')->nullable();
            $table->string('service')->nullable();
            $table->string('contact')->nullable();
            $table->string('portfolio')->nullable();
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
        Schema::dropIfExists('user_adult_information');
    }
};
