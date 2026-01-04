<?php

namespace App\Services;

use Illuminate\Support\Facades\log;

class SimpleLogger
{
    /**
     * Create a new class instance.
     */
    // public function __construct()
    // {
    //     //
    // }

    public function log($mesage)
    {
        Log::info("SimpleLogger".$mesage);
        return "Logged ".$mesage;
    }
}
