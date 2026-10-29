<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // MySQL leaves a newly created table behind when a later index statement fails.
        // In that recovery case the table already has all required columns; Laravel can mark this migration as run.
        if (Schema::hasTable('toeslag_request_status_histories')) return;

        Schema::create('toeslag_request_status_histories', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('toeslag_request_id')->constrained()->cascadeOnDelete();
            $table->foreignId('changed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('from_status')->nullable();
            $table->string('to_status');
            $table->text('note')->nullable();
            $table->timestamps();
            $table->index(['toeslag_request_id', 'created_at'], 'trsh_request_created_idx');
        });
    }
    public function down(): void { Schema::dropIfExists('toeslag_request_status_histories'); }
};
