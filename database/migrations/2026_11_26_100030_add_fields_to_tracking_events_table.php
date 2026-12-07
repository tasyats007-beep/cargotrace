<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('tracking_events', function (Blueprint $table) {
            $table->foreignId('created_by')->nullable()->after('location_id')->constrained('users')->onDelete('set null');
            $table->string('location_name')->nullable()->after('location_id');
            $table->decimal('latitude', 10, 7)->nullable()->after('location_name');
            $table->decimal('longitude', 10, 7)->nullable()->after('latitude');
            $table->boolean('is_exception')->default(false)->after('note');
        });
    }

    public function down(): void
    {
        Schema::table('tracking_events', function (Blueprint $table) {
            $table->dropForeign(['created_by']);
            $table->dropColumn(['created_by', 'location_name', 'latitude', 'longitude', 'is_exception']);
        });
    }
};
