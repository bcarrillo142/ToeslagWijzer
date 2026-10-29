<?php

namespace App\Services;

use App\Models\CalculationRuleSet;

class AllowanceCalculationService
{
    public function calculate(string $slug, array $input): array
    {
        $ruleSet = CalculationRuleSet::query()->where('allowance_slug', $slug)->where('benefit_year', (int) $input['benefit_year'])->latest('id')->firstOrFail();
        $result = match ($slug) {
            'zorgtoeslag' => $this->zorg($input, $ruleSet->rules),
            'huurtoeslag' => $this->huur($input, $ruleSet->rules),
            'kinderopvangtoeslag' => $this->opvang($input, $ruleSet->rules),
            'kindgebonden-budget' => $this->kindbudget($input, $ruleSet->rules),
        };

        return $result + ['rule_set' => $ruleSet, 'payment_frequency' => 'monthly'];
    }

    private function zorg(array $i, array $r): array
    {
        if (! $i['lives_in_netherlands'] || ! $i['has_health_insurance']) return $this->insufficient('Deze standaardberekening ondersteunt alleen inwoners met een Nederlandse zorgverzekering.');
        if ((int) $i['age'] < 18) return $this->ineligible('U moet 18 jaar of ouder zijn voor zorgtoeslag.');
        $partner = (bool) $i['has_partner']; $income = $this->income($i); $assets = $this->assets($i);
        if ($assets > ($partner ? $r['asset_limit_partner_cents'] : $r['asset_limit_single_cents'])) return $this->ineligible('Het opgegeven vermogen ligt boven de 2026-grens.');
        if ($income > ($partner ? $r['income_limit_partner_cents'] : $r['income_limit_single_cents'])) return $this->ineligible('Het gezamenlijke toetsingsinkomen ligt boven de 2026-grens.');
        $threshold = $r['income_threshold_cents'];
        $base = ($partner ? $r['norm_partner_base_rate'] : $r['norm_single_base_rate']) * $threshold;
        $extra = max(0, $income - $threshold) * $r['norm_extra_rate'];
        $annual = max(0, ($partner ? $r['partner_standard_premium_cents'] : $r['standard_premium_cents']) - $base - $extra);
        return $this->eligible(floor($annual / 1200), 'Gebaseerd op de officiële 2026-normpremie en uw opgegeven toetsingsinkomen.');
    }

    private function huur(array $i, array $r): array
    {
        if (! $i['lives_in_netherlands'] || ! $i['independent_home'] || ! $i['rental_agreement']) return $this->insufficient('Voor huurtoeslag zijn een zelfstandige woning, huurovereenkomst en woonplaats in Nederland nodig.');
        if ((int) $i['age'] < 18) return $this->ineligible('De standaardberekening ondersteunt geen huurders jonger dan 18 jaar.');
        $partner = (bool) $i['has_partner']; $assets = $this->assets($i);
        if ($assets > ($partner ? $r['asset_limit_partner_cents'] : $r['asset_limit_single_cents'])) return $this->ineligible('Het opgegeven vermogen ligt boven de 2026-grens.');
        $household = (int) $i['household_size']; $young = (int) $i['age'] < 21 && ! $i['has_child'];
        $rent = min((int) round(((float) $i['rent']) * 100), $young ? $r['rent_cap_youth_cents'] : $r['rent_cap_adult_cents']);
        $basic = $household === 1 ? $r['basic_rent_single_cents'] : $r['basic_rent_multi_cents'];
        $a = max(0, min($rent, $r['quality_limit_cents']) - $basic);
        $b = $young ? 0 : max(0, min($rent, $household <= 2 ? $r['capping_limit_small_cents'] : $r['capping_limit_large_cents']) - $r['quality_limit_cents']) * .65;
        $cap = $household <= 2 ? $r['capping_limit_small_cents'] : $r['capping_limit_large_cents'];
        $c = $young ? 0 : max(0, $rent - $cap) * .40;
        $income = $this->income($i); $point = $household === 1 ? $r['income_reference_single_cents'] : $r['income_reference_multi_cents'];
        $reduction = max(0, $income - $point) * ($household === 1 ? $r['reduction_single_rate'] : $r['reduction_multi_rate']) / 12;
        return $this->eligible(floor(max(0, $a + $b + $c - $reduction) / 100), 'Gebaseerd op de officiële huurtoeslagformule 2026 voor een standaardsituatie.');
    }

    private function opvang(array $i, array $r): array
    {
        if ((int) $i['children'] !== 1) return $this->insufficient('De eerste versie berekent kinderopvangtoeslag alleen betrouwbaar voor 1 kind; meerdere kinderen vragen een aparte urenverdeling.');
        if (! $i['registered_childcare'] || ! $i['applicant_activity'] || ((bool) $i['has_partner'] && ! $i['partner_activity'])) return $this->ineligible('Voor kinderopvangtoeslag moeten de opvang en werk-/opleidingssituatie aan de voorwaarden voldoen.');
        $income = $this->income($i);
        if ($income > 5641200) return $this->insufficient('Voor dit inkomen vereist de 2026-tabel een aanvullende staffel die in deze standaardsituatie niet wordt toegepast.');
        $type = $i['childcare_type']; $hours = min((float) $i['childcare_hours'], (float) $r['max_hours_per_month']);
        $hourly = min((float) $i['childcare_hourly_rate'], $r['max_hourly_rate_cents'][$type] / 100);
        return $this->eligible(floor($hours * $hourly * ($r['standard_rate_percent'] / 100)), 'Gebaseerd op het 2026-maximumuurtarief en 96% vergoeding in deze inkomensgroep.');
    }

    private function kindbudget(array $i, array $r): array
    {
        if (! $i['child_benefit'] || (int) $i['children'] < 1) return $this->ineligible('Kindgebonden budget vereist ten minste 1 kind jonger dan 18 jaar waarvoor kinderbijslag geldt.');
        $partner = (bool) $i['has_partner']; $assets = $this->assets($i);
        if ($assets > ($partner ? $r['asset_limit_partner_cents'] : $r['asset_limit_single_cents'])) return $this->ineligible('Het opgegeven vermogen ligt boven de 2026-grens.');
        $children = (int) $i['children'];
        $maximum = $children === 1 ? ($partner ? $r['partner_one_child_cents'] : $r['single_one_child_cents']) : ($partner ? $r['partner_two_children_cents'] : $r['single_two_children_cents']) + max(0, $children - 2) * $r['additional_child_cents'];
        $maximum += (int) $i['children_12_15'] * $r['age_12_15_cents'] + (int) $i['children_16_17'] * $r['age_16_17_cents'];
        $income = $this->income($i); $threshold = $partner ? $r['income_threshold_partner_cents'] : $r['income_threshold_single_cents'];
        $annual = max(0, $maximum - max(0, $income - $threshold) * $r['reduction_rate']);
        return $this->eligible(floor($annual / 1200), 'Gebaseerd op de 2026-bedragen, leeftijdsverhogingen en inkomensafbouw.');
    }

    private function income(array $i): int { return (int) round(((float) $i['income'] + ((bool) $i['has_partner'] ? (float) ($i['partner_income'] ?? 0) : 0)) * 100); }
    private function assets(array $i): int { return (int) round(((float) ($i['assets'] ?? 0) + ((bool) $i['has_partner'] ? (float) ($i['partner_assets'] ?? 0) : 0)) * 100); }
    private function eligible(float $monthly, string $explanation): array { return ['eligibility_status' => 'waarschijnlijk_recht', 'result_status' => 'berekend', 'monthly' => number_format($monthly, 2, '.', ''), 'explanation' => $explanation, 'assumptions' => ['Dit is een indicatieve berekening voor een standaardsituatie in 2026.', 'Alleen Dienst Toeslagen kan uw recht officieel vaststellen.']]; }
    private function ineligible(string $explanation): array { return ['eligibility_status' => 'waarschijnlijk_geen_recht', 'result_status' => 'geen_recht', 'monthly' => null, 'explanation' => $explanation, 'assumptions' => ['Dit is geen officiële beschikking.']]; }
    private function insufficient(string $explanation): array { return ['eligibility_status' => 'onvoldoende_gegevens', 'result_status' => 'onvoldoende_gegevens', 'monthly' => null, 'explanation' => $explanation, 'assumptions' => ['Gebruik de officiële proefberekening voor uw volledige situatie.']]; }
}
