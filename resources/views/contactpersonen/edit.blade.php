@extends('layout')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-2xl mx-auto">
        <div class="flex items-center mb-6">
            <a href="{{ route('contactpersonen.index') }}" class="text-blue-600 hover:text-blue-800 mr-4">
                ← Terug
            </a>
            <h1 class="text-3xl font-bold">Contactpersoon Bewerken</h1>
        </div>

        {{-- Error melding --}}
        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4" role="alert">
                <p>{{ session('error') }}</p>
            </div>
        @endif

        <div class="bg-white rounded-lg shadow-md p-6">
            <form action="{{ route('contactpersonen.update', $contactpersoon->id) }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                {{-- Naam veld --}}
                <div>
                    <label for="naam" class="block text-sm font-medium text-gray-700 mb-1">
                        Naam <span class="text-red-500">*</span>
                    </label>
                    <input 
                        type="text" 
                        id="naam" 
                        name="naam" 
                        value="{{ old('naam', $contactpersoon->naam) }}"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('naam') border-red-500 @enderror"
                        placeholder="Volledige naam"
                    >
                    @error('naam')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Telefoonnummer veld --}}
                <div>
                    <label for="telefoonnummer" class="block text-sm font-medium text-gray-700 mb-1">
                        Telefoonnummer <span class="text-red-500">*</span>
                    </label>
                    <input 
                        type="text" 
                        id="telefoonnummer" 
                        name="telefoonnummer" 
                        value="{{ old('telefoonnummer', $contactpersoon->telefoonnummer) }}"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('telefoonnummer') border-red-500 @enderror"
                        placeholder="+31 6 12345678"
                    >
                    @error('telefoonnummer')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- E-mail veld --}}
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">
                        E-mailadres <span class="text-red-500">*</span>
                    </label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        value="{{ old('email', $contactpersoon->email) }}"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('email') border-red-500 @enderror"
                        placeholder="contact@email.nl"
                    >
                    @error('email')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Bedrijf veld --}}
                <div>
                    <label for="bedrijf" class="block text-sm font-medium text-gray-700 mb-1">
                        Bedrijf
                    </label>
                    <input 
                        type="text" 
                        id="bedrijf" 
                        name="bedrijf" 
                        value="{{ old('bedrijf', $contactpersoon->bedrijf) }}"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="Bedrijfsnaam"
                    >
                </div>

                {{-- Notities veld --}}
                <div>
                    <label for="notities" class="block text-sm font-medium text-gray-700 mb-1">
                        Notities
                    </label>
                    <textarea 
                        id="notities" 
                        name="notities" 
                        rows="4"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="Extra informatie..."
                    >{{ old('notities', $contactpersoon->notities) }}</textarea>
                </div>

                {{-- Buttons --}}
                <div class="flex justify-end space-x-3">
                    <a href="{{ route('contactpersonen.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-semibold py-2 px-6 rounded-md">
                        Annuleren
                    </a>
                    <button 
                        type="submit" 
                        class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-6 rounded-md"
                    >
                        Bijwerken
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
