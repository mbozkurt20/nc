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
        Schema::create('user_abouts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users');
            $table->string('gender');
            $table->string('image');
            $table->string('birth_date');
            $table->string('web');
            $table->string('city')->nullable();
            $table->boolean('freelance');
            $table->string('level');
            $table->json('skills');
            $table->tinyInteger('year')->nullable();
            $table->tinyInteger('reference')->nullable();
            $table->tinyInteger('awards')->nullable();
            $table->tinyInteger('project')->nullable();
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
        Schema::dropIfExists('user_abouts');
    }
};
