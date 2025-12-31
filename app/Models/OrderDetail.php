<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class OrderDetail extends Model
{
    /** @use HasFactory<\Database\Factories\OrderDetailFactory> */
	use HasFactory, HasUuids;

    protected $fillable = [
        'order_id',
        'laundry_package_id',
        'quantity',
        'price',
        'total_amount',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function laundryPackage()
    {
        return $this->belongsTo(LaundryPackage::class);
    }
}
