<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sneaker;

class PageController extends Controller
{
    // Home
    public function home()
    {
        return view('home');
    }

    // Show all sneakers
    public function index()
    {
        $sneakers = Sneaker::latest()->paginate(6); // pagination
        return view('verkopers', compact('sneakers'));
    }

    // Store sneaker
    public function storeSneaker(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'size' => 'required|string|max:50',
            'description' => 'required|string',
            'price' => 'required|numeric',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $path = $request->hasFile('image')
            ? $request->file('image')->store('sneakers', 'public')
            : null;

        Sneaker::create([
            'title' => $request->title,
            'size' => $request->size,
            'description' => $request->description,
            'price' => $request->price,
            'image' => $path,
        ]);

        return redirect()->route('verkopers.index')
            ->with('success', 'Sneaker toegevoegd!');
    }

    // Delete sneaker
    public function destroy($id)
    {
        $sneaker = Sneaker::findOrFail($id);
        $sneaker->delete();

        return redirect()->route('verkopers.index')
            ->with('success', 'Sneaker verwijderd!');
    }

    // Edit form
    public function edit($id)
    {
        $sneaker = Sneaker::findOrFail($id);
        return view('verkopers-edit', compact('sneaker'));
    }

    // Update sneaker
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'size' => 'required|string|max:50',
            'description' => 'required|string',
            'price' => 'required|numeric',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $sneaker = Sneaker::findOrFail($id);

        $path = $request->hasFile('image')
            ? $request->file('image')->store('sneakers', 'public')
            : $sneaker->image;

        $sneaker->update([
            'title' => $request->title,
            'size' => $request->size,
            'description' => $request->description,
            'price' => $request->price,
            'image' => $path,
        ]);

        return redirect()->route('verkopers.index')
            ->with('success', 'Sneaker bijgewerkt!');
    }
}
