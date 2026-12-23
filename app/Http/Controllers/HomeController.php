<?php

namespace App\Http\Controllers;

class HomeController extends Controller
{
    public function index()
    {
        return view('home');
    }

    public function appointment()
    {
        return view('appointment');
    }

    public function gallery()
    {
        return view('gallery');
    }
}
