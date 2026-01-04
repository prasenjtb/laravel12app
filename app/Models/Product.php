<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    //
    public $timestamp=false;

    function seller(){
        return $this->belongsTo('App\Models\Seller','seller_id');
    }
}
