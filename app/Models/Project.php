<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $guarded = [];

    // Project ke under multiple tasks
    public function tasks() {
        return $this->hasMany(Task::class);
    }

    // Project ke multi-remarks / history / follow-ups
    public function remarks() {
        return $this->hasMany(ProjectComment::class)->latest();
    }

    // Agar project kisi specific employee ko lead/manage karne ke liye assign hai
    public function assignedUser() {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function comments()
    {
        return $this->hasMany(ProjectComment::class, 'project_id'); 
    }
}