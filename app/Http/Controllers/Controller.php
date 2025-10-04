<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Http;

abstract class Controller
{
    public function clear_front_cache($tag)
    {
        Http::get(env("FRONT_DOMAIN").'/api/revalidate', [
            'secret' => env('REVALIDATE_SECRET'),
            'tag'    => $tag,
        ]);
        
    }
}
