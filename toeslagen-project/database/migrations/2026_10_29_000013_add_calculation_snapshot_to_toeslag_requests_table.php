<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('toeslag_requests', function (Blueprint $table): void {
            $table->foreignId('calculation_id')->nullable()->after('user_id')->constrained()->nullOnDelete();
            $table->unsignedSmallInteger('calculation_year')->nullable()->after('benefit_year');
            $table->string('eligibility_status')->nullable()->after('status');
            $table->decimal('estimated_monthly_amount', 10, 2)->nullable()->after('eligibility_status');
            $table->decimal('estimated_period_amount', 10, 2)->nullable()->after('estimated_monthly_amount');
            $table->string('payment_frequency')->nullable()->after('estimated_period_amount');
        });
    }
    public function down(): void { Schema::table('toeslag_requests', function (Blueprint $table): void { $table->dropForeign(['calculation_id']); $table->dropColumn(['calculation_id', 'calculation_year', 'eligibility_status', 'estimated_monthly_amount', 'estimated_period_amount', 'payment_frequency']); }); }
};
