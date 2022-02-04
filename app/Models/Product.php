<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = ['picture','title','text'];

    public function product_detail ()
    {
        return $this->hasOne(Product_detail::class);
    }

}
