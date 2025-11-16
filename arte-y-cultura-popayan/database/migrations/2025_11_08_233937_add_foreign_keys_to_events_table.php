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
        Schema::table('events', function (Blueprint $table) {
            $table->foreign(['category_id'])->references(['id'])->on('categories')->onDelete('SET NULL');
            $table->foreign(['location_id'])->references(['id'])->on('locations')->onDelete('SET NULL');
            $table->foreign(['performing_art_id'])->references(['id'])->on('performing_arts')->onDelete('SET NULL');
            $table->foreign(['user_id'])->references(['id'])->on('users')->onDelete('CASCADE');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dropForeign('events_category_id_foreign');
            $table->dropForeign('events_location_id_foreign');
            $table->dropForeign('events_performing_art_id_foreign');
            $table->dropForeign('events_user_id_foreign');
        });
    }
};
