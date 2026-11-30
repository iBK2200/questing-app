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
        Schema::create('questers', function (Blueprint $table) {
            $table->id();
            $table->string('username');
            $table->integer('age');
            $table->bigInteger('guild_id')->unsigned();
            $table->foreign('guild_id')->references('id')->on('guilds')->onDelete('cascade')->onUpdate('cascade');
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('questers');
    }
};
