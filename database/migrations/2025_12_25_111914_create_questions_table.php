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
        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->text('question_text')->nullable(false);
            $table->string('option_A', 500)->nullable();
            $table->string('option_B', 500)->nullable();
            $table->string('option_C', 500)->nullable();
            $table->string('option_D', 500)->nullable();
            $table->enum('correct_option', ['a','b','c','d'])->nullable();
            $table->integer('marks')->nullable(false);
            $table->unsignedBigInteger('test_id');
            $table->timestamps();
            $table->foreign('test_id')
                  ->references('id')
                  ->on('tests')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('questions');
    }
};
