<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\SimpleLogger;

class TestController extends Controller
{
    //
    public function __construct(public SimpleLogger $simpleLogger)
    {
        //instance created for SimpleLogger and Injected, 
        //Provided from Container as SimpleLogger is Registered
    }

    public function index()
    {
        $message = $this->simpleLogger->log('User access this test page');
        dump($message);
    }

}
