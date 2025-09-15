<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->json('images')->nullable(); // Galerie d'images
            $table->decimal('donation_amount', 10, 2); // Montant du don
            $table->integer('stock')->default(0);
            $table->boolean('is_available')->default(true);
            $table->string('type'); // livre, uniforme
            $table->foreignId('category_id')->constrained();
            $table->foreignId('group_id')->nullable()->constrained(); // Obligatoire si type = uniforme
            $table->json('sizes')->nullable(); // Tailles disponibles pour les uniformes
            $table->string('isbn')->nullable(); // Pour les livres
            $table->string('author')->nullable(); // Pour les livres
            $table->integer('pages')->nullable(); // Pour les livres
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('articles');
    }
};
