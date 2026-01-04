<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Student extends Model
{
    
    //use HasFactory;
    protected $table = 'students'; //Table Name

    //Accesors
    // function getPhoneAttribute($val){
    //     return "+91-".$val;
    // }

    function getNameAttribute($val){
        return "Mr. ".$val;
    }

    function setNameAttribute($val){
        $this->attributes['name'] = "Mr. ".$val;
    }

    function getEmailAttribute($val){
        return $val;
    }

    // function setEmailAttribute($val){
    //     $this->attributes['email'] = $val;
    // }

    // function testFunc(){
    //     return "This is dummy function";
    // }
}
