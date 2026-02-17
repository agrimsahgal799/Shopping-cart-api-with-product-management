<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'sku',
        'description',
        'image',
        'price',
        'quantity_status',
        'stock_quantity',
        'is_active',
        'discount_status',
        'discount_type',
        'discount_value',
    ];
}
