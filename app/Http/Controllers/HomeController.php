<?php

namespace App\Http\Controllers;

use App\Models\Shoe;
use App\Models\Category;

class HomeController extends Controller
{
    public function index()
    {
        return view('home', [
            'shoeCount' => Shoe::count(),
            'categoryCount' => Category::count(),
        ]);
    }
}
