<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Employee;
use App\Models\EmployeeDocument; // Agar model ka naam alag hai toh apne hisab se adjust karein

class EmployeeDocumentSeeder extends Seeder
{
    public function run(): void
    {
        $employee = Employee::find(9) ?? Employee::first();

        if ($employee) {
            $employee->documents()->createMany([
                [
                    'document_type' => 'Passport',
                    'document_number' => 'PASS-987654',
                    'remarks' => 'Verified by HR department',
                    'document_file_path' => 'documents/dummy_passport.pdf'
                ],
                [
                    'document_type' => 'Employment Contract',
                    'document_number' => 'CONT-2026-09',
                    'remarks' => 'Signed copy received',
                    'document_file_path' => 'documents/dummy_contract.pdf'
                ]
            ]);
        }
    }
}