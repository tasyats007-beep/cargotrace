<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('shipments', function (Blueprint $table) {
            $table->string('cargo_type')->default('General Cargo')->after('weight');
            $table->decimal('volume_cbm', 8, 2)->nullable()->after('cargo_type');
            $table->timestamp('expected_departure')->nullable()->after('eta');
            $table->timestamp('expected_arrival')->nullable()->after('expected_departure');
            $table->timestamp('estimated_arrival')->nullable()->after('expected_arrival');
            $table->boolean('is_delayed')->default(false)->after('estimated_arrival');
            $table->integer('delay_hours')->default(0)->after('is_delayed');
            $table->string('delay_reason')->nullable()->after('delay_hours');
            $table->timestamp('delivered_at')->nullable()->after('delay_reason');
        });
    }

    public function down(): void
    {
        Schema::table('shipments', function (Blueprint $table) {
            $table->dropColumn([
                'cargo_type',
                'volume_cbm',
                'expected_departure',
                'expected_arrival',
                'estimated_arrival',
                'is_delayed',
                'delay_hours',
                'delay_reason',
                'delivered_at',
            ]);
        });
    }
};
