<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserAdvancement extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'level',
        'step',
    ];

    protected $casts = [
        'level' => 'integer',
        'step' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
