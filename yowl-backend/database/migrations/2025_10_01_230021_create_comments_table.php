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
        Schema::create('comments', function (Blueprint $table) {
            $table->id();

            // Foreign keys
            $table->foreignId('page_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->foreignId('parent_id')->nullable()->constrained('comments')->onDelete('cascade');

            // Content
            $table->text('content');
            $table->text('element_selector')->nullable();
            $table->text('commented_text_snippet')->nullable();

            // Moderation and voting fields
            $table->boolean('is_edited')->default(false);
            $table->boolean('is_hidden')->default(false);
            $table->integer('upvotes')->default(0)->unsigned();
            $table->integer('downvotes')->default(0)->unsigned();
            $table->integer('score')->default(0);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('comments');
    }
};
