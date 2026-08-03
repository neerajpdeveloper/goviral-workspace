<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Message extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'type','sender_id', 'receiver_id', 'subject', 'body', 'read_at', 'is_starred'
    ];

    protected $casts = [
        'read_at' => 'datetime',
    ];

    public function sender() {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function receiver() {
        return $this->belongsTo(User::class, 'receiver_id');
    }

    public function attachments() {
        return $this->hasMany(MessageAttachment::class);
    }
}