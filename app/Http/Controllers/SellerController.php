<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Seller;
use App\Models\Product;

class SellerController extends Controller
{
    //
    function index(Seller $key){
        return $key;    //->all()
    }

    function list(){
        //return Seller::find(1)->productData;
        return Seller::find(2)->productData;
    }

    function manyRel(){
        return Seller::find(1)->ProductManyData;
    }

    function manyToOne(){
        //return Product::all();
        $data = Product::with('seller')->get();
        return $data;
    }
}
