<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('toeslag_requests', function (Blueprint $table): void {
            $table->foreignId('reviewed_by')->nullable()->after('user_id')->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable()->after('submitted_at');
            $table->text('review_note')->nullable()->after('reviewed_at');
            $table->index(['status', 'reviewed_by']);
        });
    }

    public function down(): void
    {
        Schema::table('toeslag_requests', function (Blueprint $table): void {
            $table->dropForeign(['reviewed_by']);
            $table->dropIndex(['status', 'reviewed_by']);
            $table->dropColumn(['reviewed_by', 'reviewed_at', 'review_note']);
        });
    }
};
