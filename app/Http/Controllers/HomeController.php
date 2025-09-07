<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Display the homepage
     */
    public function index()
    {
        return view('home');
    }

    /**
     * Display about page
     */
    public function about()
    {
        return view('about');
    }

    /**
     * Display services page
     */
    public function services()
    {
        return view('services');
    }

    /**
     * Display contact page
     */
    public function contact()
    {
        return view('contact');
    }
}
