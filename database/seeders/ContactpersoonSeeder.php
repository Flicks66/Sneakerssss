<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Contactpersoon;

class ContactpersoonSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $contactpersonen = [
            [
                'naam' => 'Jan de Vries',
                'telefoonnummer' => '+31 6 12345678',
                'email' => 'jan.devries@example.nl',
                'bedrijf' => 'Sneaker World',
                'notities' => 'Hoofdcontactpersoon voor leveringen',
            ],
            [
                'naam' => 'Maria Janssen',
                'telefoonnummer' => '+31 6 23456789',
                'email' => 'maria.janssen@example.nl',
                'bedrijf' => 'Nike Nederland',
                'notities' => 'Verantwoordelijk voor verkoop',
            ],
            [
                'naam' => 'Ahmed Hassan',
                'telefoonnummer' => '+31 6 34567890',
                'email' => 'ahmed.hassan@example.nl',
                'bedrijf' => 'Adidas Store',
                'notities' => 'Contact voor speciale bestellingen',
            ],
            [
                'naam' => 'Sophie Bakker',
                'telefoonnummer' => '+31 6 45678901',
                'email' => 'sophie.bakker@example.nl',
                'bedrijf' => 'Puma Benelux',
                'notities' => 'Marketing manager',
            ],
            [
                'naam' => 'Thomas van Dam',
                'telefoonnummer' => '+31 6 56789012',
                'email' => 'thomas.vandam@example.nl',
                'bedrijf' => 'Reebok NL',
                'notities' => 'Business development',
            ],
        ];

        foreach ($contactpersonen as $contactpersoon) {
            Contactpersoon::create($contactpersoon);
        }
    }
}
