<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Wish extends Model
{
    use HasFactory;

    protected $fillable = [
        'guest_name',
        'message',
        'avatar_color',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];
}