<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employee_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('employees')->onDelete('cascade');
            $table->string('document_type', 100); // Jaise: PAN Card, Voter ID, Experience Letter, etc.
            $table->string('document_number', 100);
            $table->string('document_file_path', 255)->nullable(); // File upload ka path ya URL
            $table->text('remarks')->nullable(); // HR comments ya rejection reason
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employee_documents');
    }
};