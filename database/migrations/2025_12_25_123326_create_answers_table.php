<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('answers', function (Blueprint $table) {
            $table->id();
            $table->enum('selected_option', ['a', 'b', 'c', 'd']);
            $table->boolean('is_correct')->default(false);
            
            $table->unsignedBigInteger('test_attempt_id');  
            $table->unsignedBigInteger('question_id');      
            $table->timestamps();
            
            $table->foreign('test_attempt_id')
                  ->references('id')
                  ->on('test_attempts')
                  ->onDelete('cascade'); 
            
            $table->foreign('question_id')
                  ->references('id')
                  ->on('questions')
                  ->onDelete('cascade'); 
            
            $table->unique(['test_attempt_id', 'question_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('answers');
    }
};