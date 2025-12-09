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
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('created_for')
            ->constrained('users')
            ->cascadeOnDelete();
            $table->foreignId('created_by')
            ->constrained('users')
            ->cascadeOnDelete()
            ->nullable();
            $table->string('reference_type');
            $table->integer('reference_id');
            $table->text('content');
            $table->boolean('is_read')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
