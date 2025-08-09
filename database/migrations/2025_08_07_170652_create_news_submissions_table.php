<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('news_submissions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('category_id');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description');
            $table->string('location');
            $table->string('reporter_name');
            $table->string('contact');
            $table->string('email')->nullable();
            $table->string('sources')->nullable();
            $table->json('media_files')->nullable(); // Store uploaded files info
            $table->enum('status', ['pending', 'under_review', 'approved', 'rejected', 'published'])->default('pending');
            $table->text('admin_notes')->nullable();
            $table->integer('points_awarded')->default(0);
            $table->timestamp('published_at')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('reviewed_at')->nullable();
            $table->integer('views_count')->default(0);
            $table->integer('likes_count')->default(0);
            $table->boolean('is_breaking_news')->default(false);
            $table->boolean('is_featured')->default(false);
            $table->json('metadata')->nullable(); // Additional data like location coordinates, etc.
            $table->timestamps();
            
            $table->index(['status', 'created_at']);
            $table->index(['category_id', 'status']);
            $table->index(['user_id', 'status']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('news_submissions');
    }
};
