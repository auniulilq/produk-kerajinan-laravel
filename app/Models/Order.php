<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
   protected $fillable = ['user_id', 'product_id', 'customer_name', 'phone_number', 'quantity', 'total_price', 'address', 'payment_proof', 'status'];

public function product() {
    return $this->belongsTo(Product::class);
}

public function user() {
    return $this->belongsTo(User::class);
}

}
