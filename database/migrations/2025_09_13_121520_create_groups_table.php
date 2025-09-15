<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('groups', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // FJU, TFTEEN, EVG, Ouvriers, CALEB, EBI
            $table->string('full_name');
            $table->text('description')->nullable();
            $table->string('color', 7)->default('#000000'); // Code couleur hex
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('groups');
    }
};
