<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    // Yeh line zaroori hai taake hum controller se data save kar sakein
    protected $guarded = [];

    // Relationship: Ek Order mein bohot saray Items hote hain
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    // Relationship: Order kisi user ka ho sakta hai
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}