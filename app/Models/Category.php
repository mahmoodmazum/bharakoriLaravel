<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'cat_tag',
        'cat_name',
        'cat_description',
        'is_active',
        'created_by',
        'modified_by',
    ];

    // inside Category class
public function subcategories()
{
    return $this->hasMany(\App\Models\SubCategory::class, 'cat_id');
}

}
