@extends('layout')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-3xl mx-auto">
        <div class="flex items-center mb-6">
            <a href="{{ route('verkopers.index') }}" class="text-blue-600 hover:text-blue-800 mr-4">
                ← Terug naar Verkopers
            </a>
            <h1 class="text-3xl font-bold">Contactpersonen Koppelen</h1>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <h2 class="text-xl font-semibold mb-2">{{ $sneaker->title }}</h2>
            <p class="text-gray-600">Maat: {{ $sneaker->size }} | Prijs: €{{ number_format($sneaker->price, 2) }}</p>
        </div>

        {{-- Success melding --}}
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4" role="alert">
                <p>{{ session('success') }}</p>
            </div>
        @endif

        {{-- Error melding --}}
        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4" role="alert">
                <p>{{ session('error') }}</p>
            </div>
        @endif

        <div class="bg-white rounded-lg shadow-md p-6">
            <form action="{{ route('verkopers.storeContactpersonen', $sneaker->id) }}" method="POST">
                @csrf

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-3">
                        Selecteer Contactpersonen <span class="text-red-500">*</span>
                    </label>
                    
                    @if($alleContactpersonen->count() > 0)
                        <div class="space-y-2 max-h-96 overflow-y-auto border border-gray-300 rounded p-4">
                            @foreach($alleContactpersonen as $contactpersoon)
                                <label class="flex items-center space-x-3 p-3 hover:bg-gray-50 rounded cursor-pointer">
                                    <input 
                                        type="checkbox" 
                                        name="contactpersonen[]" 
                                        value="{{ $contactpersoon->id }}"
                                        {{ in_array($contactpersoon->id, $gekoppeldeIds) ? 'checked' : '' }}
                                        class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500"
                                    >
                                    <div class="flex-1">
                                        <p class="font-medium text-gray-900">{{ $contactpersoon->naam }}</p>
                                        <p class="text-sm text-gray-600">
                                            {{ $contactpersoon->email }} | {{ $contactpersoon->telefoonnummer }}
                                            @if($contactpersoon->bedrijf)
                                                | {{ $contactpersoon->bedrijf }}
                                            @endif
                                        </p>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-500">
                            Geen contactpersonen beschikbaar. 
                            <a href="{{ route('contactpersonen.create') }}" class="text-blue-600 hover:underline">
                                Voeg er een toe
                            </a>
                        </p>
                    @endif

                    @error('contactpersonen')
                        <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-end space-x-3 mt-6">
                    <a href="{{ route('verkopers.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-semibold py-2 px-6 rounded-md">
                        Annuleren
                    </a>
                    <button 
                        type="submit" 
                        class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-6 rounded-md"
                    >
                        Opslaan
                    </button>
                </div>
            </form>
        </div>

        {{-- Info box --}}
        <div class="mt-4 bg-blue-50 border border-blue-200 rounded-lg p-4">
            <p class="text-sm text-blue-800">
                <strong>💡 Tip:</strong> Je kunt meerdere contactpersonen selecteren door ze aan te vinken. 
                Klik op "Opslaan" om de wijzigingen toe te passen.
            </p>
        </div>
    </div>
</div>
@endsection
