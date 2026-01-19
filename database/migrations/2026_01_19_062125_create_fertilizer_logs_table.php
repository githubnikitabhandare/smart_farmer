<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  /**
   * Run the migrations.
   *
   * @return void
   */
  public function up()
  {
    Schema::create('fertilizer_logs', function (Blueprint $table)
    {
      $table->id();
      $table->foreignId('crop_id')->constrained()->onDelete('cascade');
      $table->string('fertilizer_name');
      $table->string('purpose');
      $table->string('quantity');
      $table->date('applied_date');
      $table->text('notes')->nullable();
      $table->timestamps();
    });
  }

  /**
   * Reverse the migrations.
   *
   * @return void
   */
  public function down()
  {
    Schema::dropIfExists('fertilizer_logs');
  }
};
