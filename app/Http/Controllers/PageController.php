<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sneaker;
use App\Models\Contactpersoon;
use Illuminate\Support\Facades\Log;
use Exception;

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

    // Show sneaker with contactpersonen (using JOIN)
    public function editSneaker($id)
    {
        try {
            $sneaker = Sneaker::findOrFail($id);
            
            // Get contactpersonen met JOIN voor gekoppelde contacten
            $gekoppeldeContactpersonen = Contactpersoon::join('contactpersoon_sneaker', 'contactpersonen.id', '=', 'contactpersoon_sneaker.contactpersoon_id')
                ->where('contactpersoon_sneaker.sneaker_id', $id)
                ->select('contactpersonen.*', 'contactpersoon_sneaker.created_at as gekoppeld_op')
                ->get();
            
            return view('verkopers-edit', compact('sneaker', 'gekoppeldeContactpersonen'));
            
        } catch (Exception $e) {
            Log::error('Failed to load sneaker details: ' . $e->getMessage());
            
            return redirect()->route('verkopers.index')
                ->with('error', 'Fout bij het laden van verkoper.');
        }
    }

    // Show form to link contactpersonen to sneaker
    public function manageContactpersonen($id)
    {
        try {
            $sneaker = Sneaker::findOrFail($id);
            
            // Alle contactpersonen
            $alleContactpersonen = Contactpersoon::orderBy('naam')->get();
            
            // Reeds gekoppelde IDs
            $gekoppeldeIds = $sneaker->contactpersonen()->pluck('contactpersonen.id')->toArray();
            
            return view('verkopers-contactpersonen', compact('sneaker', 'alleContactpersonen', 'gekoppeldeIds'));
            
        } catch (Exception $e) {
            Log::error('Failed to load contactpersonen form: ' . $e->getMessage());
            
            return redirect()->route('verkopers.index')
                ->with('error', 'Fout bij het laden van contactpersonen.');
        }
    }

    // Store contactpersonen koppeling
    public function storeContactpersonen(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                'contactpersonen' => 'required|array|min:1',
                'contactpersonen.*' => 'exists:contactpersonen,id'
            ], [
                'contactpersonen.required' => 'Selecteer minimaal één contactpersoon',
                'contactpersonen.min' => 'Selecteer minimaal één contactpersoon',
            ]);

            $sneaker = Sneaker::findOrFail($id);
            
            // Sync contactpersonen (verwijdert oude en voegt nieuwe toe)
            $sneaker->contactpersonen()->sync($validated['contactpersonen']);

            return redirect()->route('verkopers.index')
                ->with('success', 'Contactpersonen succesvol gekoppeld!');

        } catch (Exception $e) {
            Log::error('Failed to link contactpersonen: ' . $e->getMessage());
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Fout bij het koppelen van contactpersonen.');
        }
    }

    // Remove contactpersoon from sneaker
    public function detachContactpersoon($sneakerId, $contactpersoonId)
    {
        try {
            $sneaker = Sneaker::findOrFail($sneakerId);
            $sneaker->contactpersonen()->detach($contactpersoonId);

            return redirect()->back()
                ->with('success', 'Koppeling succesvol verwijderd!');

        } catch (Exception $e) {
            Log::error('Failed to detach contactpersoon: ' . $e->getMessage());
            
            return redirect()->back()
                ->with('error', 'Fout bij het verwijderen van koppeling.');
        }
    }
}
