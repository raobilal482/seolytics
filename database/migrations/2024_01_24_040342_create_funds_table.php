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
    Schema::create('funds', function (Blueprint $table) {
      $table->id();
      $table->string('type');
      $table->float('amount', 10, 2);
      $table->foreignId('user_id')
        ->constrained()
        ->cascadeOnDelete();
      $table->boolean('is_useable')
        ->default(false);
      $table->unsignedBigInteger('reference_id')
        ->nullable();
      $table->string('reference_type')
        ->nullable();
      $table->timestamps();
      $table->softDeletes();
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists('funds');
  }
};
