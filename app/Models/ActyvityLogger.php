<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActyvityLogger extends Model
{
    protected $fillable = [
        'user_id',
        'role',
        'ip_address',
        'user_agent',
        'url',
        'model',
        'model_id',
        'action',
        'old_values',
        'new_values',
    ];

    protected $cast = [
        'old_values' => 'array',
        'new_values' => 'array',
    ];
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
