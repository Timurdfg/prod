<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    /** @use HasFactory<\Database\Factories\ItemFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'price',
        'category_id',
        'country_id',
        'description',
        'image',
        'count',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    
    public function country()
    {
        return $this->belongsTo(Country::class);
    }
}
