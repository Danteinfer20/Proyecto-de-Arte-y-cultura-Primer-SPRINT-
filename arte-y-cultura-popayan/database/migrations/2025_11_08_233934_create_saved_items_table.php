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
        Schema::create('saved_items', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('user_id');
            $table->string('savable_type');
            $table->bigInteger('savable_id');
            $table->string('collection_name')->default('default');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['savable_type', 'savable_id']);
            $table->index(['user_id', 'collection_name']);
            $table->unique(['user_id', 'savable_type', 'savable_id', 'collection_name'], 'saved_items_user_id_savable_type_savable_id_collection_name_uni');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('saved_items');
    }
};
