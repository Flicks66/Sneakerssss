<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sneaker;

class VerkoperController extends Controller
{
    public function index()
    {
        // Get all sneakers from the database
        $sneakers = Sneaker::all();

        // Pass sneakers to the view
        return view('verkoper', compact('sneakers'));
    }
}
