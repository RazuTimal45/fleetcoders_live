<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class About extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'meta_keyword',
        'meta_title',
        'meta_description',
        'description',
        'status',
        'created_by',
        'updated_by',
    ];

}
