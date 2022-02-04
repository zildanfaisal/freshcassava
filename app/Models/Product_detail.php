<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product_detail extends Model
{
    use HasFactory;

    protected $fillable = ['text'];

    public function product ()
    {
        return $this->hasOne(Product::class);
    }
}
