<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectComment extends Model
{
    protected $table = 'project_comments'; // Table name mapping
    protected $guarded = [];

    // Kis user ne comment kiya hai
    public function user() {
        return $this->belongsTo(User::class);
    }

    // Yeh comment kis project se related hai
    public function project() {
        return $this->belongsTo(Project::class);
    }
}