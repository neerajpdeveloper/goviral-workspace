<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeDocument extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    // Relation: Ye document kis employee ka hai
    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }
}