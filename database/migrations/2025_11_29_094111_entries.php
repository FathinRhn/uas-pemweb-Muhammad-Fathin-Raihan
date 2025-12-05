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
        Schema::create('entries', function (Blueprint $table) {
            // Primary key (entry_id)
            $table->id('entry_id');

            $table->string('sanskrit_HK_word', 100);
            $table->string('english_word', 150);
            $table->string('devanagari_word', 150)->nullable();
            $table->string('sanskrit_iast_word', 150)->nullable();
            $table->string('sanskrit_grammar', 50)->nullable();
            $table->string('english_additional_info', 255)->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('entries');
    }
};
