<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('allowance_information', function (Blueprint $table): void {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('category');
            $table->text('intro');
            $table->timestamps();
        });

        $now = now();
        $rows = collect(config('toeslagen.allowances', []))->map(fn (array $item, string $slug) => [
            'slug' => $slug, 'name' => $item['name'], 'category' => $item['category'], 'intro' => $item['intro'], 'created_at' => $now, 'updated_at' => $now,
        ])->values()->all();
        if ($rows !== []) DB::table('allowance_information')->insert($rows);
    }

    public function down(): void { Schema::dropIfExists('allowance_information'); }
};
