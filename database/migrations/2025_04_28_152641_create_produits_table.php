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
        Schema::create('produits', function (Blueprint $table) {
            $table->id();
            $table->string("nomproduit");
            $table->string('slug');
            $table->string("imgproduit");
            $table->string("colorproduit");
            $table->decimal("prixproduit", 10, 2);
            $table->text("materielapplication");
            $table->text("dilution");
            $table->text("nettoyagemateriel");
            $table->text("hygienesecurite");
            $table->text("conditionnement");
            $table->text("dureeconservation");
            $table->text("destination");
            $table->text("particularite");
            $table->text("caracteristiquetechnique");
            $table->text("support");
            $table->text("impression");
            $table->text("finition");
            $table->text("neufanciens");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produits');
    }
};
