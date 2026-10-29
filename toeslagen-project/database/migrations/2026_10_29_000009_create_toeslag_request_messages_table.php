<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('toeslag_request_messages', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('toeslag_request_id')->constrained()->cascadeOnDelete();
            $table->foreignId('sender_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('type');
            $table->text('body');
            $table->timestamps();
            $table->index(['toeslag_request_id', 'created_at']);
        });
    }

    public function down(): void { Schema::dropIfExists('toeslag_request_messages'); }
};
