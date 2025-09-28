<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    protected $casts = [
        'blocks' => 'array',
        'type' => 'array',
    ];
    use HasFactory;
}
