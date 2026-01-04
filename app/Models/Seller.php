<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Seller extends Model
{
    //
    public $timestamp=false;

    function productData(){
        return $this->hasOne('App\Models\product','seller_id');
    }

    function ProductManyData(){
        return $this->hasMany('App\Models\product');
    }
}
