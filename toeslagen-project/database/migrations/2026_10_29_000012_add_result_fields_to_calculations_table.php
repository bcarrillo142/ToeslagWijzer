<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('calculations', function (Blueprint $table): void {
            $table->foreignId('calculation_rule_set_id')->nullable()->after('user_id')->constrained()->nullOnDelete();
            $table->string('eligibility_status')->default('onvoldoende_gegevens')->after('result_status');
            $table->decimal('estimated_monthly_amount', 10, 2)->nullable()->after('eligibility_status');
            $table->decimal('estimated_period_amount', 10, 2)->nullable()->after('estimated_monthly_amount');
            $table->string('payment_frequency')->nullable()->after('estimated_period_amount');
            $table->json('assumptions')->nullable()->after('explanation');
            $table->timestamp('calculated_at')->nullable()->after('assumptions');
        });
    }
    public function down(): void { Schema::table('calculations', function (Blueprint $table): void { $table->dropForeign(['calculation_rule_set_id']); $table->dropColumn(['calculation_rule_set_id', 'eligibility_status', 'estimated_monthly_amount', 'estimated_period_amount', 'payment_frequency', 'assumptions', 'calculated_at']); }); }
};
