<?php

namespace App\Http\Controllers;

use App\Models\Carousel;
use Illuminate\Http\Request;

class MainController extends Controller
{
    function home(){
        $carousel = Carousel::all();
        return view('home', compact('carousel'));
    }
}
