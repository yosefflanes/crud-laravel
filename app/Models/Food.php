<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Food extends Model
{
    use SoftDeletes;

    protected $table = 'foods';

    protected $fillable = [
        'name',
        'description',
        'price',
        'stock',
        'category',
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
    ];

    protected $casts = ['deleted_at' => 'datetime'];
}
