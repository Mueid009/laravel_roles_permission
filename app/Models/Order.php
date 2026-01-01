<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{

    protected $fillable = [
        'order_no',
        'customer_name',
        'address',
        'order_date',
        'total_amount'
    ];

    public function products()
    {
        return $this->belongsToMany(Product::class);
    }
}
