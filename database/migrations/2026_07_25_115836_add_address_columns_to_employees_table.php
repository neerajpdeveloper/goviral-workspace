<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            // Yahan hum do naye text columns add kar rahe hain
            $table->text('current_address')->nullable()->after('special_allowance');
            $table->text('permanent_address')->nullable()->after('current_address');
        });
    }

    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            // Agar rollback karna pade toh ye columns drop ho jayenge
            $table->dropColumn(['current_address', 'permanent_address']);
        });
    }
};