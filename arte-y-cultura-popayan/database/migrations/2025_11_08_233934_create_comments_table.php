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
        Schema::create('comments', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('user_id');
            $table->string('commentable_type');
            $table->bigInteger('commentable_id');
            $table->text('content');
            $table->bigInteger('parent_id')->nullable()->index();
            $table->integer('depth')->default(0);
            $table->enum('status', ['pending', 'approved', 'spam', 'trash'])->default('approved');
            $table->integer('like_count')->default(0);
            $table->integer('reply_count')->default(0);
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();

            $table->index(['commentable_type', 'commentable_id']);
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
        Schema::dropIfExists('comments');
    }
};
