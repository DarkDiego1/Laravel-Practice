<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index() {
        //return "Este es el mensaje desde el controller";
        return view('Welcome');
    }
}
