<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    /** @use HasFactory<\Database\Factories\ProductFactory> */
    use HasFactory;


    protected $guarded = [];

    public function penjualans(){
        return $this->hasMany(Product::class,'id_product');
    }
    public function pembelians(){
        return $this->hasMany(Pembelian::class,'id_product');
    }

}
