<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('visits', function (Blueprint $table) {
            if (!Schema::hasColumn('visits', 'city')) {
                $table->string('city', 100)->nullable()->after('ip');
            }
            
            if (!Schema::hasColumn('visits', 'country')) {
                $table->string('country', 100)->nullable()->after('city');
            }
            
            if (!Schema::hasColumn('visits', 'device_type')) {
                $table->string('device_type', 20)->nullable()->after('country');
            }
        });
    }

    public function down(): void
    {
        Schema::table('visits', function (Blueprint $table) {
            $table->dropColumn(['city', 'country', 'device_type']);
        });
    }
};