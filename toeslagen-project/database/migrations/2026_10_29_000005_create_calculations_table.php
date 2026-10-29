<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('calculations', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('allowance_slug');
            $table->unsignedSmallInteger('benefit_year');
            $table->json('inputs');
            $table->string('result_status')->default('indicatie_niet_berekend');
            $table->text('explanation');
            $table->timestamps();
            $table->index(['user_id', 'allowance_slug']);
        });
    }

    public function down(): void { Schema::dropIfExists('calculations'); }
};
