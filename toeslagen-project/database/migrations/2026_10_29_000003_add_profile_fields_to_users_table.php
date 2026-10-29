<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->string('address')->nullable()->after('email');
            $table->string('city')->nullable()->after('address');
            $table->unsignedInteger('annual_income')->nullable()->after('city');
            $table->unsignedTinyInteger('household_size')->nullable()->after('annual_income');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropColumn(['address', 'city', 'annual_income', 'household_size']);
        });
    }
};
