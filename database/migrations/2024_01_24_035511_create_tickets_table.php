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
    Schema::create('tickets', function (Blueprint $table) {
      $table->id();
      $table->string('subject');
      $table->foreignId('ticket_type_id')
        ->constrained('types')
        ->cascadeOnDelete();
      $table->text('description');
      $table->timestamp('resolved_at')
        ->nullable();
      $table->foreignId('assigned_to')
        ->constrained('users')
        ->cascadeOnDelete();
      $table->foreignId('created_by')
        ->constrained('users')
        ->cascadeOnDelete();
      $table->timestamps();
      $table->softDeletes();
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists('tickets');
  }
};
