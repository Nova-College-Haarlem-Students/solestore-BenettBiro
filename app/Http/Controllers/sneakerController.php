<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Sneaker;


class sneakerController extends Controller
{
  public function sneakers()
{
    $sneakers= Sneaker::with('brand')->get();
    return view('categories.sneakers', compact('sneakers'));
}
   public function show(Sneaker $sneaker)
    {
     $sneaker->load('brand');
    return view('categories.show', compact('sneaker'));
    }
    

}

