<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::table('employees', function (Blueprint $table) {
        // Purane text wale columns ko hata sakte hain ya rehne de sakte hain (hum yahan hata rahe hain)
        if (Schema::hasColumn('employees', 'department')) {
            $table->dropColumn('department');
        }
        if (Schema::hasColumn('employees', 'designation')) {
            $table->dropColumn('designation');
        }

        // Naya designation_id foreign key column add kar rahe hain
        $table->foreignId('designation_id')->nullable()->constrained('designations')->nullOnDelete();
    });
}

public function down(): void
{
    Schema::table('employees', function (Blueprint $table) {
        $table->dropForeign(['designation_id']);
        $table->dropColumn('designation_id');
        $table->string('department')->nullable();
        $table->string('designation')->nullable();
    });
}
};
