<?php

namespace App\Http\Controllers;

class HomeController extends Controller
{
    public function index()
    {
        return view('home', [
            'nav'        => config('restoran.nav'),
            'menu'       => config('restoran.menu'),
            'boxes'      => config('restoran.boxes'),
            'flavors'    => config('restoran.flavors'),
            'orderSteps' => config('restoran.order_steps'),
            'posts'      => config('restoran.posts'),
            'box'        => '06',
        ]);
    }
}