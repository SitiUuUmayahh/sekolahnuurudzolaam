<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'content',
        'attachment',
        'user_id',
        'is_important',
        'expires_at',
        'status',
    ];

    protected $casts = [
        'expires_at' => 'date',
        'is_important' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
