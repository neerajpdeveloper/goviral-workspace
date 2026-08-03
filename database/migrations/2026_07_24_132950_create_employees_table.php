<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            
            // User login account linkage (Optional)
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();

            // Personal Information
            $table->string('employee_code')->unique(); // e.g., EMP-1001
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email')->unique();
            $table->string('phone')->nullable();
            
            // Job Information
            $table->string('department'); // e.g., Engineering, HR
            $table->string('designation'); // e.g., Laravel Developer
            $table->date('joining_date');
            $table->enum('status', ['active', 'on_leave', 'terminated'])->default('active');
            
            // Salary & Perks (JSON array)
            $table->decimal('salary', 12, 2)->default(0.00);
            $table->json('perks')->nullable(); // e.g., ["PF", "Cab", "Health Insurance"]

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};