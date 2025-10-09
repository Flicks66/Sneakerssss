<?php

namespace App\Http\Controllers;

use App\Models\Contactpersoon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Exception;

class ContactpersoonController extends Controller
{
    /**
     * Toon alle contactpersonen met JOIN
     */
    public function index()
    {
        try {
            // Gebruik LEFT JOIN om contactpersonen met users te combineren
            $contactpersonen = Contactpersoon::leftJoin('users', 'contactpersonen.user_id', '=', 'users.id')
                ->select(
                    'contactpersonen.*',
                    'users.name as user_name',
                    'users.email as user_email'
                )
                ->orderBy('contactpersonen.naam', 'asc')
                ->get();

            return view('contactpersonen.index', compact('contactpersonen'));

        } catch (Exception $e) {
            Log::error('Failed to load contactpersonen: ' . $e->getMessage());
            
            return redirect()->back()
                ->with('error', 'Fout bij het laden van contactpersonen.');
        }
    }

    /**
     * Toon formulier om nieuwe contactpersoon toe te voegen
     */
    public function create()
    {
        return view('contactpersonen.create');
    }

    /**
     * Sla nieuwe contactpersoon op met validatie en try-catch
     */
    public function store(Request $request)
    {
        try {
            // Validatie - naam, telefoonnummer en email zijn verplicht
            $validated = $request->validate([
                'naam' => 'required|string|max:255',
                'telefoonnummer' => 'required|string|max:20',
                'email' => 'required|email|max:255|unique:contactpersonen,email',
                'bedrijf' => 'nullable|string|max:255',
                'notities' => 'nullable|string',
            ], [
                'naam.required' => 'Naam is verplicht',
                'telefoonnummer.required' => 'Telefoonnummer is verplicht',
                'email.required' => 'E-mailadres is verplicht',
                'email.email' => 'Voer een geldig e-mailadres in',
                'email.unique' => 'Dit e-mailadres bestaat al',
            ]);

            // Probeer de contactpersoon op te slaan
            $contactpersoon = Contactpersoon::create($validated);

            // Succesvol toegevoegd
            return redirect()->route('contactpersonen.index')
                ->with('success', 'Contactpersoon succesvol toegevoegd!');

        } catch (Exception $e) {
            // Log de fout
            Log::error('Failed to create contactpersoon: ' . $e->getMessage());

            // Toon foutmelding aan gebruiker
            return redirect()->back()
                ->withInput()
                ->with('error', 'Er is een fout opgetreden bij het toevoegen van de contactpersoon. Probeer het later opnieuw.');
        }
    }

    /**
     * Toon formulier om contactpersoon te bewerken
     */
    public function edit(Contactpersoon $contactpersoon)
    {
        try {
            return view('contactpersonen.edit', compact('contactpersoon'));
        } catch (Exception $e) {
            Log::error('Failed to load edit form: ' . $e->getMessage());
            
            return redirect()->route('contactpersonen.index')
                ->with('error', 'Fout bij het laden van contactpersoon.');
        }
    }

    /**
     * Update contactpersoon met validatie en try-catch
     */
    public function update(Request $request, Contactpersoon $contactpersoon)
    {
        try {
            $validated = $request->validate([
                'naam' => 'required|string|max:255',
                'telefoonnummer' => 'required|string|max:20',
                'email' => 'required|email|max:255|unique:contactpersonen,email,' . $contactpersoon->id,
                'bedrijf' => 'nullable|string|max:255',
                'notities' => 'nullable|string',
            ], [
                'naam.required' => 'Naam is verplicht',
                'telefoonnummer.required' => 'Telefoonnummer is verplicht',
                'email.required' => 'E-mailadres is verplicht',
                'email.email' => 'Voer een geldig e-mailadres in',
            ]);

            $contactpersoon->update($validated);

            return redirect()->route('contactpersonen.index')
                ->with('success', 'Contactpersoon succesvol bijgewerkt!');

        } catch (Exception $e) {
            Log::error('Failed to update contactpersoon: ' . $e->getMessage());
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Fout bij het bijwerken van contactpersoon.');
        }
    }

    /**
     * Verwijder contactpersoon
     */
    public function destroy(Contactpersoon $contactpersoon)
    {
        try {
            $contactpersoon->delete();

            return redirect()->route('contactpersonen.index')
                ->with('success', 'Contactpersoon succesvol verwijderd!');

        } catch (Exception $e) {
            Log::error('Failed to delete contactpersoon: ' . $e->getMessage());
            
            return redirect()->back()
                ->with('error', 'Fout bij het verwijderen van contactpersoon.');
        }
    }
}
