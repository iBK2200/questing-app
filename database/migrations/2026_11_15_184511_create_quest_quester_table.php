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
        Schema::create('quest_quester', function (Blueprint $table) {
            $table->primary(['quester_id', 'quest_id']);
            $table->bigInteger('quester_id')->unsigned();
            $table->bigInteger('quest_id')->unsigned();
            $table->timestamps();

            $table->foreign('quester_id')->references('id')->on('questers')->onDelete('cascade')->onUpdate('cascade');
            $table->foreign('quest_id')->references('id')->on('quests')->onDelete('cascade')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quest_quester');
    }
};
