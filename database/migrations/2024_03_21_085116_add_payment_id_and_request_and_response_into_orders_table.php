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
        Schema::table('orders', function (Blueprint $table) {
          $table->text('request')->after('buyer_id');
          $table->text('response');
          $table->unsignedBigInteger('payment_id')->unsigned()->index()->nullable();
          $table->foreign('payment_id')->references('id')->on('account_configs')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('request');
            $table->dropColumn('response');
            $table->dropForeign('orders_payment_id_foreign');
            $table->dropColumn('payment_id');
        });
    }
};
