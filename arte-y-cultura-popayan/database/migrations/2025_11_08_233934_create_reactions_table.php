<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('reactions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('user_id');
            $table->string('reactionable_type');
            $table->bigInteger('reactionable_id');
            $table->enum('type', ['like', 'love', 'laugh', 'wow', 'sad', 'angry', 'celebrate'])->default('like');
            $table->timestamps();

            $table->index(['reactionable_type', 'reactionable_id']);
            $table->index(['reactionable_type', 'reactionable_id', 'type']);
            $table->unique(['user_id', 'reactionable_type', 'reactionable_id']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('reactions');
    }
};
