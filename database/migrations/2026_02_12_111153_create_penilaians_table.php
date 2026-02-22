<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::create('penilaians', function (Blueprint $table) {
        $table->id();
        $table->foreignId('kelas_id')->constrained()->onDelete('cascade');
        $table->integer('lantai');
        $table->integer('meja');
        $table->integer('dinding');
        $table->integer('jendela');
        $table->decimal('rata_rata', 5, 2);
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penilaians');
    }
};
