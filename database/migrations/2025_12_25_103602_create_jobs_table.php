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
        Schema::create('jobs', function (Blueprint $table) {
            $table->id();
            $table->string('title', 200)->nullable(false);
            $table->text('description')->nullable(false);
            $table->integer('duration_minutes')->nullable(false);
            $table->integer('total_marks')->nullable(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedBigInteger('admin_id');
            $table->unsignedBigInteger('test_id')->nullable();
            $table->timestamps();

            $table->foreign('admin_id')
                  ->references('id')
                  ->on('users')
                  ->onDelete('cascade');

            $table->foreign('test_id')
                  ->references('id')
                  ->on('tests')
                  ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jobs');
    }
};
