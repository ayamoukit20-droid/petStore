<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id('id_commande');
            $table->unsignedBigInteger('id_client'); 
            $table->foreign('id_client')->references('id')->on('users')->onDelete('cascade');
            $table->timestamp('date_commande')->useCurrent();
            $table->decimal('total', 10, 2);
            $table->enum('statut', ['en attente', 'expédiée', 'livrée'])->default('en attente');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};