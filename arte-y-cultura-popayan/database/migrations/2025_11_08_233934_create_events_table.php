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
        Schema::create('events', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('user_id');
            $table->bigInteger('category_id')->nullable();
            $table->bigInteger('performing_art_id')->nullable();
            $table->bigInteger('location_id')->nullable();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description');
            $table->text('short_description')->nullable();
            $table->string('featured_image')->nullable();
            $table->timestamp('start_date');
            $table->timestamp('end_date');
            $table->string('duration')->nullable();
            $table->decimal('price')->default(0);
            $table->integer('capacity')->nullable();
            $table->integer('available_spots')->nullable();
            $table->enum('status', ['draft', 'published', 'cancelled', 'completed'])->default('draft');
            $table->enum('type', ['online', 'in_person', 'hybrid'])->default('in_person');
            $table->string('online_link')->nullable();
            $table->json('requirements')->nullable();
            $table->integer('view_count')->default(0);
            $table->integer('attendance_count')->default(0);
            $table->timestamps();

            $table->index(['start_date', 'status']);
            $table->index(['user_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('events');
    }
};
