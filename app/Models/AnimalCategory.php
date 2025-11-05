<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AnimalCategory extends Model
{
    use HasFactory;

    protected $table = 'animal_category';

    protected $fillable = [
        'animal_id',
        'category_id',
    ];

    public function animal()
    {
        return $this->belongsTo(Animal::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
