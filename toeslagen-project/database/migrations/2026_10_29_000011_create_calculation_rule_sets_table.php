<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('calculation_rule_sets', function (Blueprint $table): void {
            $table->id();
            $table->string('allowance_slug');
            $table->unsignedSmallInteger('benefit_year');
            $table->string('version');
            $table->string('source_title');
            $table->string('source_url', 1000);
            $table->timestamp('checked_at');
            $table->json('rules');
            $table->timestamps();
            $table->unique(['allowance_slug', 'benefit_year', 'version']);
        });

        $now = now();
        DB::table('calculation_rule_sets')->insert([
            ['allowance_slug' => 'zorgtoeslag', 'benefit_year' => 2026, 'version' => '2026.1', 'source_title' => 'Berekening zorgtoeslag 2026', 'source_url' => 'https://download.belastingdienst.nl/toeslagen/docs/berekening_zorgtoeslag_tg0821z62fd.pdf', 'checked_at' => $now, 'rules' => json_encode(['standard_premium_cents' => 211900, 'partner_standard_premium_cents' => 423800, 'income_threshold_cents' => 2973600, 'income_limit_single_cents' => 4085700, 'income_limit_partner_cents' => 5114200, 'asset_limit_single_cents' => 14601100, 'asset_limit_partner_cents' => 18463300, 'norm_single_base_rate' => 0.01912, 'norm_partner_base_rate' => 0.04289, 'norm_extra_rate' => 0.1373]), 'created_at' => $now, 'updated_at' => $now],
            ['allowance_slug' => 'huurtoeslag', 'benefit_year' => 2026, 'version' => '2026.1', 'source_title' => 'Berekening huurtoeslag 2026', 'source_url' => 'https://download.belastingdienst.nl/toeslagen/docs/berekening_huurtoeslag_tg0831z62fd.pdf', 'checked_at' => $now, 'rules' => json_encode(['asset_limit_single_cents' => 3847900, 'asset_limit_partner_cents' => 7695800, 'rent_cap_youth_cents' => 49820, 'rent_cap_adult_cents' => 93293, 'basic_rent_single_cents' => 20252, 'basic_rent_multi_cents' => 20071, 'quality_limit_cents' => 49820, 'capping_limit_small_cents' => 71302, 'capping_limit_large_cents' => 76414, 'income_reference_single_cents' => 2342500, 'income_reference_multi_cents' => 3150000, 'reduction_single_rate' => 0.27, 'reduction_multi_rate' => 0.22]), 'created_at' => $now, 'updated_at' => $now],
            ['allowance_slug' => 'kinderopvangtoeslag', 'benefit_year' => 2026, 'version' => '2026.1', 'source_title' => 'Berekening kinderopvangtoeslag 2026', 'source_url' => 'https://download.belastingdienst.nl/toeslagen/docs/berekening_kinderopvangtoeslag_tg0801z61fd.pdf', 'checked_at' => $now, 'rules' => json_encode(['max_hourly_rate_cents' => ['dagopvang' => 1123, 'bso' => 998, 'gastouder' => 849], 'max_hours_per_month' => 230, 'standard_rate_percent' => 96]), 'created_at' => $now, 'updated_at' => $now],
            ['allowance_slug' => 'kindgebonden-budget', 'benefit_year' => 2026, 'version' => '2026.1', 'source_title' => 'Berekening kindgebonden budget 2026', 'source_url' => 'https://download.belastingdienst.nl/toeslagen/docs/berekening_kindgebonden_budget_tg0811z61fd.pdf', 'checked_at' => $now, 'rules' => json_encode(['asset_limit_single_cents' => 14601100, 'asset_limit_partner_cents' => 18463300, 'single_one_child_cents' => 599600, 'single_two_children_cents' => 857600, 'partner_one_child_cents' => 258000, 'partner_two_children_cents' => 516000, 'additional_child_cents' => 258000, 'age_12_15_cents' => 72400, 'age_16_17_cents' => 96400, 'income_threshold_single_cents' => 2973600, 'income_threshold_partner_cents' => 3914100, 'reduction_rate' => 0.076]), 'created_at' => $now, 'updated_at' => $now],
        ]);
    }

    public function down(): void { Schema::dropIfExists('calculation_rule_sets'); }
};
