<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class user_cart extends Model
{
    use HasFactory;

    protected $table = 'user_cart';

    protected $fillable = [
        'user_id',
        'product_id',
        'quantity',
        'product_price',
        'cookie_id'
    ];

    public function isCartCreatedForUser($pid, $uid = null, $cookie_id = null)
    {
        $where = ['product_id' => $pid];
        if (!is_null($uid)) {
            $where['user_id'] = $uid;
        } elseif (!is_null($cookie_id)) {
            $where['cookie_id'] = $cookie_id;
        }

        // echo '<pre>';print_r($where);die();

        return self::where($where)->count();
    }

    public function products()
    {
        return $this->belongsTo(\App\Models\Product::class, 'product_id');
    }
}
