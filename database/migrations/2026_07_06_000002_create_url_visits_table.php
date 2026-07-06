<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('url_visits', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('url_id')->constrained('urls')->cascadeOnDelete();
            $table->timestamp('visited_at')->index();
            $table->string('browser')->nullable();
            $table->string('operating_system')->nullable();
            $table->string('country', 100)->nullable();
            $table->string('city', 100)->nullable();
            $table->text('referrer')->nullable();
            $table->text('user_agent')->nullable();
            $table->string('device_type', 50)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('url_visits');
    }
};
