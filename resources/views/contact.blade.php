@extends('layout')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-2xl mx-auto bg-white rounded-lg shadow-md p-6">
        <h1 class="text-3xl font-bold mb-6">Contactformulier</h1>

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

        <form action="{{ route('contact.store') }}" method="POST" class="space-y-4">
            @csrf

            {{-- Naam veld --}}
            <div>
                <label for="naam" class="block text-sm font-medium text-gray-700 mb-1">
                    Naam <span class="text-red-500">*</span>
                </label>
                <input 
                    type="text" 
                    id="naam" 
                    name="naam" 
                    value="{{ old('naam') }}"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('naam') border-red-500 @enderror"
                    placeholder="Uw naam"
                >
                @error('naam')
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
                    value="{{ old('email') }}"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('email') border-red-500 @enderror"
                    placeholder="uw@email.nl"
                >
                @error('email')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Bericht veld --}}
            <div>
                <label for="bericht" class="block text-sm font-medium text-gray-700 mb-1">
                    Bericht <span class="text-red-500">*</span>
                </label>
                <textarea 
                    id="bericht" 
                    name="bericht" 
                    rows="5"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('bericht') border-red-500 @enderror"
                    placeholder="Uw bericht..."
                >{{ old('bericht') }}</textarea>
                @error('bericht')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Verstuur button --}}
            <div class="flex justify-end">
                <button 
                    type="submit" 
                    class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-6 rounded-md transition duration-200"
                >
                    Verstuur
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
