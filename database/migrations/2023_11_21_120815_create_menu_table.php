<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMenuTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('menu', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 100)->nullable();
            $table->string('icon', 100)->nullable();
            $table->string('uri', 100)->nullable()->unique();
            $table->enum('tipe', ['dropdown', 'menu'])->default('dropdown')->nullable();
            $table->string('level_id', 100)->nullable();
            $table->integer('deleted')->length(1)->nullable();
            $table->integer('created_by')->length(11)->nullable();
            $table->string('created_username', 100)->nullable();
            $table->integer('updated_by')->length(11)->nullable();
            $table->string('updated_username', 100)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::dropIfExists('menu');
    }
};
