<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    // Data save karne ke liye permission
    protected $guarded = [];

    // Relationship: Item kisi Order ka hissa hai
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    // Relationship: Item kisi Product se juda hai
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}