<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            // Bank Details
            $table->string('bank_name')->nullable()->after('perks');
            $table->string('account_number')->nullable()->after('bank_name');
            $table->string('ifsc_code')->nullable()->after('account_number');
            $table->string('branch_name')->nullable()->after('ifsc_code');
            $table->string('pan_number')->nullable()->after('branch_name');
            $table->string('aadhaar_number')->nullable()->after('pan_number');
            
            // Statutory Details
            $table->string('pf_number')->nullable()->after('aadhaar_number');
            $table->string('uan_number')->nullable()->after('pf_number');
            $table->string('esi_number')->nullable()->after('uan_number');

            // Specific Service Perks & Allowances (Monthly breakdown)
            $table->decimal('hra_allowance', 10, 2)->default(0)->after('esi_number');
            $table->decimal('mobile_allowance', 10, 2)->default(0)->after('hra_allowance');
            $table->decimal('travel_allowance', 10, 2)->default(0)->after('mobile_allowance');
            $table->decimal('medical_allowance', 10, 2)->default(0)->after('travel_allowance');
            $table->decimal('special_allowance', 10, 2)->default(0)->after('medical_allowance');
        });
    }

    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropColumn([
                'bank_name', 'account_number', 'ifsc_code', 'branch_name', 
                'pan_number', 'aadhaar_number', 'pf_number', 'uan_number', 
                'esi_number', 'hra_allowance', 'mobile_allowance', 
                'travel_allowance', 'medical_allowance', 'special_allowance'
            ]);
        });
    }
};