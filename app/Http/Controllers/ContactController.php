<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Exception;

class ContactController extends Controller
{
    /**
     * Toon het contactformulier
     */
    public function index()
    {
        return view('contact');
    }

    /**
     * Verstuur het contactformulier met validatie en try-catch
     */
    public function store(Request $request)
    {
        try {
            // Validatie - email is verplicht
            $validated = $request->validate([
                'naam' => 'required|string|max:255',
                'email' => 'required|email|max:255',
                'bericht' => 'required|string|min:10',
            ], [
                'naam.required' => 'Naam is verplicht',
                'email.required' => 'E-mailadres is verplicht',
                'email.email' => 'Voer een geldig e-mailadres in',
                'bericht.required' => 'Bericht is verplicht',
                'bericht.min' => 'Bericht moet minimaal 10 karakters bevatten',
            ]);

            // Probeer het bericht op te slaan
            $contact = Contact::create([
                'naam' => $validated['naam'],
                'email' => $validated['email'],
                'bericht' => $validated['bericht'],
                'status' => 'nieuw',
            ]);

            // Succesvol verzonden
            return redirect()->route('contact.index')
                ->with('success', 'Uw bericht is succesvol verzonden! We nemen zo spoedig mogelijk contact met u op.');

        } catch (Exception $e) {
            // Log de fout
            Log::error('Contact form submission failed: ' . $e->getMessage());

            // Toon foutmelding aan gebruiker
            return redirect()->back()
                ->withInput()
                ->with('error', 'Er is een fout opgetreden bij het versturen van uw bericht. Probeer het later opnieuw.');
        }
    }

    /**
     * Toon alle contactberichten met JOIN (voor admin)
     */
    public function admin()
    {
        try {
            // Gebruik JOIN om contact berichten met gebruikers te combineren
            $contacts = Contact::leftJoin('users', 'contacts.user_id', '=', 'users.id')
                ->select(
                    'contacts.*',
                    'users.name as user_name',
                    'users.email as user_email'
                )
                ->orderBy('contacts.created_at', 'desc')
                ->get();

            return view('contact-admin', compact('contacts'));

        } catch (Exception $e) {
            Log::error('Failed to load contact messages: ' . $e->getMessage());
            
            return redirect()->back()
                ->with('error', 'Fout bij het laden van contactberichten.');
        }
    }

    /**
     * Update status van contactbericht
     */
    public function updateStatus(Request $request, Contact $contact)
    {
        try {
            $validated = $request->validate([
                'status' => 'required|in:nieuw,gelezen,afgehandeld'
            ]);

            $contact->update(['status' => $validated['status']]);

            return redirect()->back()
                ->with('success', 'Status succesvol bijgewerkt.');

        } catch (Exception $e) {
            Log::error('Failed to update contact status: ' . $e->getMessage());
            
            return redirect()->back()
                ->with('error', 'Fout bij het bijwerken van de status.');
        }
    }
}
