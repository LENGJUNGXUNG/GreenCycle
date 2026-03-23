<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone', 25)->nullable()->after('email');
            $table->text('address')->nullable()->after('phone');
            $table->foreignId('zone_id')->nullable()->after('address')->constrained('zones')->nullOnDelete();
            $table->enum('role', ['resident', 'staff', 'admin'])->default('resident')->after('zone_id');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('zone_id');
            $table->dropColumn(['phone', 'address', 'role']);
        });
    }
};
