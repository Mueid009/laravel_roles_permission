<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'id',
        'name',
        'category_id',
        'price'
    ];

    public function category(){
        return $this->belongsTo(Category::class);
    }

    public function order(){
        return $this->belongsToMany(Order::class);
    }
}
