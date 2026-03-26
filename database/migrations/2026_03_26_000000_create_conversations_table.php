<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  public function up(): void
  {
    Schema::create('conversations', function (Blueprint $table): void {
      $table->uuid('id')->primary();
      $table->string('apify_run_id')->index();
      $table->json('messages');
      $table->timestamps();
    });
  }

  public function down(): void
  {
    Schema::dropIfExists('conversations');
  }
};
