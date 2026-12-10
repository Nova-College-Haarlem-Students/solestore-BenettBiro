<?php

namespace App\Http\Controllers;
use App\Models\Price;
use Illuminate\Http\Request;

class PriceController extends Controller
{
    public function index()
    {
        $prices = Price::with('sneaker')->orderBy('in_effect_date', 'desc')->get();

        return view('prices.index', compact('prices'));
    }
}
