<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('account_requests', function (Blueprint $table) {
            $table->id();
            $table->string('type', 20);
            $table->string('name')->nullable();
            $table->string('email');
            $table->string('nis', 30)->nullable();
            $table->text('note')->nullable();
            $table->string('status', 20)->default('pending');
            $table->timestamps();
            $table->index(['type', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('account_requests');
    }
};
