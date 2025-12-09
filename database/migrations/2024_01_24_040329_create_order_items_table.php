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
    Schema::create('order_items', function (Blueprint $table) {
      $table->id();
      $table->string('title');
      $table->boolean('with_articles')
      ->nullable();
      $table->string('url');
      $table->string('keywords');
      $table->string('domain_name');
      $table->string('docs_url')
      ->nullable();
      $table->foreignId('order_id')
        ->constrained()
        ->cascadeOnDelete();
        $table->foreignId('site_id')
        ->constrained()
        ->cascadeOnDelete();
      $table->float('price_with_admin_percentage', 10, 2);
      $table->float('price_without_admin_percentage', 10, 2);
      $table->string('moz_da')
        ->nullable();
      $table->string('semrush_as')
        ->nullable();
      $table->string('semrush_trafic')
        ->nullable();
      $table->string('ahref_dr')
        ->nullable();
      $table->string('ahref_trafic')
        ->nullable();
      $table->string('ahref_reffering_domain')
        ->nullable();
      $table->string('ahref_linked_domains')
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
    Schema::dropIfExists('order_items');
  }
};
