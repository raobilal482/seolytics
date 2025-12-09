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
    Schema::create('attachmentables', function (Blueprint $table) {
      $table->id();
      $table->unsignedInteger('attachment_id');
      $table->unsignedInteger('attachmentable_id');
      $table->string('attachmentable_type');
      $table->timestamps();
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists('attachmentables');
  }
};
