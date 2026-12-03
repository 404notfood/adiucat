<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserNewContent extends Model
{
    use HasFactory;


    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'user_id',
        'escoltar',
        'veure',
        'mapa',
        'bonus',
    ];

    protected $casts = [
        'escoltar' => 'boolean',
        'veure' => 'boolean',
        'mapa' => 'boolean',
        'bonus' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
