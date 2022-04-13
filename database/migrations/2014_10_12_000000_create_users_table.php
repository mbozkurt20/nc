<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('full_name')->nullable();
            $table->string('username')->unique();
            $table->string('email')->unique();
            $table->string('photo')->nullable();
            $table->string('banner')->nullable();
            $table->string('location')->nullable();
            $table->string('phone')->nullable();
            $table->string('background')->nullable();
            $table->string('job')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('role')->default(2);
            $table->boolean('status')->default(true);
            $table->boolean('active')->default(false);
            $table->boolean('freeze')->default(false);
            $table->rememberToken();
            $table->bigInteger('google_id')->nullable();
            $table->string('email_verification_token')->nullable();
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
        Schema::dropIfExists('users');
    }
}
