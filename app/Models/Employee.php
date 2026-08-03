<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'first_name',
        'last_name',
        'phone',
        'email',
        'employee_code',
        'designation_id',
        'joining_date',
        'salary',
        'bank_name',
        'account_number',
        'ifsc_code',
        'branch_name',
        'pan_number',
        'aadhaar_number',
        'perks',
        'pf_number',
        'uan_number',
        'esi_number',
        'hra_allowance',
        'mobile_allowance',
        'travel_allowance',
        'medical_allowance',
        'special_allowance',
        'current_address',
        'permanent_address',
    ];

    protected $casts = [
        'joining_date' => 'date',
        'salary'       => 'decimal:2',
        'perks'        => 'array', // JSON perk column ko auto array mein convert karega
    ];

    // Helper: Full name direct access ke liye ($employee->full_name)
    public function getFullNameAttribute(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }

    // Relationship: User account link (agar login setup karwayein)
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }


public function designation()
{
    return $this->belongsTo(Designation::class, 'designation_id');
}
    // Relationship: Attendance logs
    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    public function documents()
{
    return $this->hasMany(EmployeeDocument::class, 'employee_id');
}
    
}