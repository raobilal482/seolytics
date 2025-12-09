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
    Schema::create('orders', function (Blueprint $table) {
      $table->id();
      $table->text('additional_description')
        ->nullable();
      $table->timestamp('delivery_date_time')
        ->nullable();
      $table->float('total_items_price', 10, 2)
      ->nullable();
      $table->text('article_links')
        ->nullable();
      $table->foreignId('seller_id')
        ->constrained('users')
        ->cascadeOnDelete();
      $table->foreignId('buyer_id')
        ->constrained('users')
        ->cascadeOnDelete();
      $table->boolean('is_eligible_withdrawal_amount')->default(false);
      $table->boolean('is_request_withdrawal_amount')->default(false);
      $table->boolean('is_sending_withdrawal_amount')->default(false);
      // $table->text('additional_notes')->nullable();
      $table->string('updated_by')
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
    Schema::dropIfExists('orders');
  }
};
