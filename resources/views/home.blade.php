@extends('layout')

@section('content')
<div class="max-w-6xl mx-auto px-6 py-12">

    <!-- Hero Banner -->
    <div class="relative bg-gray-900 text-white rounded-2xl overflow-hidden mb-20">
        <img src="https://i.ytimg.com/vi/49MKnS3yM1M/maxresdefault.jpg" 
             alt="Sneakers" 
             class="absolute inset-0 w-full h-full object-cover opacity-60">
        <div class="relative z-10 text-center py-32 px-6">
            <h1 class="text-5xl font-extrabold mb-6">Welkom bij <span class="text-blue-400">Sneakerss</span></h1>
            <p class="text-lg max-w-2xl mx-auto mb-8">
                Dé plek waar je sneakers kunt <span class="font-semibold">kopen en verkopen</span>.  
                Bouw je collectie uit of geef jouw sneakers een nieuw leven!
            </p>
            <a href="{{ route('verkopers.index') }}" 
               class="px-6 py-3 bg-blue-600 text-white font-semibold rounded-lg shadow hover:bg-blue-700 transition">
                Ontdek Sneakers
            </a>
        </div>
    </div>

    <!-- Wat wij doen -->
    <div class="mb-20">
        <h2 class="text-3xl font-bold text-gray-800 mb-8 text-center">Wat je kunt doen bij Sneakerss</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
            
            <!-- Verkopen -->
            <div class="bg-white rounded-xl shadow-lg p-8 text-center hover:shadow-2xl transition">
                <h3 class="text-2xl font-bold text-gray-800 mb-4">Verkoop je Sneakers</h3>
                <p class="text-gray-600 mb-6">
                    Plaats eenvoudig een advertentie met foto, maat, beschrijving en prijs.  
                    Binnen enkele minuten staat jouw sneaker online voor duizenden andere sneakerfans.
                </p>
                <a href="{{ route('verkopers.index') }}" 
                   class="px-6 py-3 bg-blue-600 text-white font-semibold rounded-lg shadow hover:bg-blue-700 transition">
                    Start met Verkopen
                </a>
            </div>

            <!-- Kopen -->
            <div class="bg-white rounded-xl shadow-lg p-8 text-center hover:shadow-2xl transition">
                <h3 class="text-2xl font-bold text-gray-800 mb-4">Koop Sneakers</h3>
                <p class="text-gray-600 mb-6">
                    Ontdek een breed aanbod van unieke en populaire sneakers.  
                    Vergelijk prijzen, lees beschrijvingen en vind jouw perfecte paar.
                </p>
                <a href="{{ route('verkopers.index') }}" 
                   class="px-6 py-3 bg-blue-600 text-white font-semibold rounded-lg shadow hover:bg-blue-700 transition">
                    Bekijk het Aanbod
                </a>
            </div>

        </div>
    </div>

    <!-- Call to Action -->
    <div class="text-center bg-blue-600 text-white rounded-2xl shadow-lg p-12">
        <h2 class="text-3xl font-bold mb-4">Word vandaag nog lid van Sneakerss</h2>
        <p class="text-lg mb-6">Begin direct met kopen en verkopen van jouw favoriete sneakers.</p>
        <a href="{{ route('verkopers.index') }}" 
           class="bg-white text-blue-600 px-6 py-3 rounded-lg font-semibold hover:bg-gray-100 transition">
           Start Nu
        </a>
    </div>

</div>
@endsection
