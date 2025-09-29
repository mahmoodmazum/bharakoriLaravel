<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubCategory extends Model
{
    use HasFactory;

    protected $table = 'sub_categories';

    protected $fillable = [
        'cat_id',
        'sub_cat_tag',
        'sub_cat_name',
        'sub_cat_desc',
        'is_home_render',
        'is_active',
    ];

    // Relationship to Category
    public function category()
    {
        return $this->belongsTo(Category::class, 'cat_id');
    }

     public function attributes()
    {
        return $this->hasMany(Attribute::class, 'sub_category_id');
    }
}
