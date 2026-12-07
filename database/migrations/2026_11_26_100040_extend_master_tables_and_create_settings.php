<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('carriers', function (Blueprint $table) {
            $table->string('service_type')->default('sea')->after('code');
            $table->string('contact_email')->nullable()->after('service_type');
            $table->string('phone')->nullable()->after('contact_email');
            $table->boolean('is_active')->default(true)->after('phone');
        });

        Schema::table('locations', function (Blueprint $table) {
            $table->string('city')->nullable()->after('name');
            $table->string('country')->nullable()->after('city');
            $table->boolean('is_hub')->default(false)->after('type');
        });

        Schema::table('notifications', function (Blueprint $table) {
            $table->foreignId('shipment_id')->nullable()->after('user_id')->constrained('shipments')->onDelete('cascade');
            $table->string('type')->default('info')->after('body');
        });

        Schema::table('audit_logs', function (Blueprint $table) {
            $table->text('description')->nullable()->after('model_id');
            $table->json('metadata')->nullable()->after('description');
        });

        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->string('description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');

        Schema::table('audit_logs', function (Blueprint $table) {
            $table->dropColumn(['description', 'metadata']);
        });

        Schema::table('notifications', function (Blueprint $table) {
            $table->dropForeign(['shipment_id']);
            $table->dropColumn(['shipment_id', 'type']);
        });

        Schema::table('locations', function (Blueprint $table) {
            $table->dropColumn(['city', 'country', 'is_hub']);
        });

        Schema::table('carriers', function (Blueprint $table) {
            $table->dropColumn(['service_type', 'contact_email', 'phone', 'is_active']);
        });
    }
};
