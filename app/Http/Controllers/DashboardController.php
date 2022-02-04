<?php

namespace App\Http\Controllers;

use App\Models\Team;
use App\Models\About;
use App\Models\Value;
use App\Models\Footer;
use App\Models\Header;
use App\Models\Product;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function show()
    {
        $header = Header::all();
        $about = About::all();
        $value = Value::all();
        $product = Product::all();
        $team = Team::all();
        $footer = Footer::all();
        return view('dashboard', compact('header','about','value','product','team','footer'));
    }
}
