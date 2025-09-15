<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('carts', function (Blueprint $table) {
            $table->id();
            $table->string('session_id');
            $table->foreignId('article_id')->constrained();
            $table->integer('quantity');
            $table->string('size')->nullable();
            $table->timestamps();
            
            $table->index(['session_id', 'article_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('carts');
    }
};
