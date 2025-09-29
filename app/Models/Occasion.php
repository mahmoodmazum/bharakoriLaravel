<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Occasion extends Model
{
    use HasFactory;

    protected $fillable = [
        'occasion_tag',
        'occasion_name',
        'occasion_description',
        'is_active',
        'created_by',
        'modified_by',
    ];
}
