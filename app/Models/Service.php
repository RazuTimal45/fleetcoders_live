<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'icon',
        'title',
        'slug',
        'meta_keyword',
        'meta_title',
        'meta_description',
        'description',
        'status',
        'created_by',
        'updated_by',
    ];
}
