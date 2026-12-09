<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subscription_packages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->decimal('price', 10, 2)->default(0);
            $table->enum('billing_cycle', ['monthly', 'yearly'])->default('monthly');
            $table->unsignedInteger('max_students')->default(500);
            $table->unsignedInteger('max_staff')->default(50);
            $table->json('features')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('schools', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code')->unique();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->text('address')->nullable();
            $table->string('city')->nullable();
            $table->string('state')->nullable();
            $table->string('logo')->nullable();
            $table->foreignId('subscription_package_id')->nullable()->constrained('subscription_packages')->nullOnDelete();
            $table->date('subscription_expires_at')->nullable();
            $table->string('academic_year')->default('2026-2027');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('school_id')->nullable()->after('id')->constrained('schools')->nullOnDelete();
            $table->string('phone')->nullable()->after('email')->index();
            $table->enum('user_type', ['super_admin', 'school_admin', 'teacher', 'parent'])->default('parent')->after('phone');
            $table->string('fcm_token')->nullable()->after('user_type');
            $table->string('otp_code', 10)->nullable()->after('fcm_token');
            $table->timestamp('otp_expires_at')->nullable()->after('otp_code');
            $table->boolean('is_active')->default(true)->after('otp_expires_at');
        });

        Schema::create('hardware_inventories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->nullable()->constrained('schools')->nullOnDelete();
            $table->enum('device_type', ['biometric', 'gps', 'router', 'sim_card']);
            $table->string('serial_number')->unique();
            $table->string('imei_or_sim')->nullable();
            $table->string('model_name')->nullable();
            $table->enum('status', ['in_stock', 'assigned', 'faulty', 'maintenance'])->default('in_stock');
            $table->timestamp('assigned_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('global_settings', function (Blueprint $table) {
            $table->id();
            $table->enum('group', ['sms', 'notifications', 'payment_gateway', 'backups', 'general'])->default('general');
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->boolean('is_encrypted')->default(false);
            $table->timestamps();
        });

        Schema::create('api_modules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->unique()->constrained('schools')->cascadeOnDelete();
            $table->boolean('attendance')->default(true);
            $table->boolean('live_tracking')->default(true);
            $table->boolean('fees')->default(true);
            $table->boolean('timetable')->default(true);
            $table->boolean('leave')->default(true);
            $table->boolean('newsletter')->default(true);
            $table->boolean('homework')->default(true);
            $table->boolean('ptm')->default(true);
            $table->boolean('event')->default(true);
            $table->boolean('exam')->default(true);
            $table->boolean('report')->default(true);
            $table->boolean('drop_location')->default(true);
            $table->boolean('holiday')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('api_modules');
        Schema::dropIfExists('global_settings');
        Schema::dropIfExists('hardware_inventories');
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['school_id']);
            $table->dropColumn(['school_id', 'phone', 'user_type', 'fcm_token', 'otp_code', 'otp_expires_at', 'is_active']);
        });
        Schema::dropIfExists('schools');
        Schema::dropIfExists('subscription_packages');
    }
};
