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
    Schema::create('sites', function (Blueprint $table) {
      $table->id();
      $table->string('title');
      $table->boolean('with_articles')
      ->nullable();
      $table->string('domain_article_link');
      $table->integer('order_completion_days');
      $table->string('sku');
      $table->float('price_with_articles', 10, 2);
      $table->float('price_without_articles', 10, 2);
      $table->float('admin_percentage', 10, 2);
      $table->float('price_without_articles_with_admin_percentage', 10, 2);
      $table->float('price_with_articles_with_admin_percentage', 10, 2);
      $table->foreignId('language_id')
        ->constrained('types')
        ->cascadeOnDelete();
      $table->foreignId('category_id')
        ->constrained('types')
        ->cascadeOnDelete();
      $table->foreignId('site_ownership_type_id')
        ->constrained('types')
        ->cascadeOnDelete();
      $table->foreignId('site_type_id')
        ->constrained('types')
        ->cascadeOnDelete();
      $table->foreignId('seller_id')
        ->constrained('users')
        ->cascadeOnDelete();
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
      $table->text('ownership_code')
        ->nullable();
      $table->boolean('is_active')
        ->default(false);
      $table->timestamps();
      $table->softDeletes();
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists('sites');
  }
};
