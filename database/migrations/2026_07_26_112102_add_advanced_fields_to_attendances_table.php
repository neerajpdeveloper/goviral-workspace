<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->string('ip_address')->nullable();
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->boolean('is_late')->default(false);
            $table->boolean('is_early_exit')->default(false);
            $table->string('total_working_hours')->nullable();
            $table->boolean('is_manual')->default(false); // Admin manual override check
        });
    }

    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->dropColumn([
                'ip_address', 
                'latitude', 
                'longitude', 
                'is_late', 
                'is_early_exit', 
                'total_working_hours', 
                'is_manual'
            ]);
        });
    }
};