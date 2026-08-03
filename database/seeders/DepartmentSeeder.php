<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Department;
use App\Models\Designation;

class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        // 1. IT Department
        $it = Department::firstOrCreate(['name' => 'IT & Software']);
        Designation::firstOrCreate(['department_id' => $it->id, 'title' => 'Backend Developer']);
        Designation::firstOrCreate(['department_id' => $it->id, 'title' => 'Frontend Developer']);

        // 2. HR Department
        $hr = Department::firstOrCreate(['name' => 'Human Resources']);
        Designation::firstOrCreate(['department_id' => $hr->id, 'title' => 'HR Manager']);
        Designation::firstOrCreate(['department_id' => $hr->id, 'title' => 'HR Executive']);

        // 3. Marketing Department
        $mkt = Department::firstOrCreate(['name' => 'Digital Marketing']);
        Designation::firstOrCreate(['department_id' => $mkt->id, 'title' => 'SEO Specialist']);
    }
}