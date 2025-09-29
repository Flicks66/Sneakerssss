@extends('layout')

@section('content')
<div class="max-w-6xl mx-auto px-6 py-10">
    <h1 class="text-4xl font-extrabold text-gray-900 mb-10">Verkoop je Sneakers</h1>

    <!-- Success message -->
    @if(session('success'))
        <div class="mb-6 p-4 bg-green-500 text-white rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    <!-- Validation errors -->
    @if($errors->any())
        <div class="mb-6 p-4 bg-red-500 text-white rounded-lg">
            <ul class="list-disc pl-6">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Sneaker Form -->
    <div class="bg-white shadow-xl rounded-xl p-8 mb-12">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Nieuwe Sneaker Toevoegen</h2>

        <form action="{{ route('verkopers.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div>
                <label for="title" class="block text-sm font-semibold text-gray-700">Titel</label>
                <input type="text" name="title" id="title" value="{{ old('title') }}" 
                       class="mt-1 w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
            </div>

            <div>
                <label for="size" class="block text-sm font-semibold text-gray-700">Maat</label>
                <input type="text" name="size" id="size" value="{{ old('size') }}"
                       class="mt-1 w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
            </div>

            <div>
                <label for="description" class="block text-sm font-semibold text-gray-700">Beschrijving</label>
                <textarea name="description" id="description" rows="3"
                          class="mt-1 w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('description') }}</textarea>
            </div>

            <div>
                <label for="price" class="block text-sm font-semibold text-gray-700">Prijs (€)</label>
                <input type="number" name="price" id="price" step="0.01" value="{{ old('price') }}"
                       class="mt-1 w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
            </div>

            <div>
                <label for="image" class="block text-sm font-semibold text-gray-700">Afbeelding</label>
                <input type="file" name="image" id="image" class="mt-2">
            </div>

            <button type="submit" class="px-6 py-3 bg-blue-600 text-white font-semibold rounded-lg shadow hover:bg-blue-700">
                + Voeg Sneaker Toe
            </button>
        </form>
    </div>

    <!-- Sneakers for Sale -->
    <h2 class="text-3xl font-bold text-gray-900 mb-8">Sneakers te koop</h2>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
        @forelse($sneakers as $sneaker)
            <div class="bg-white rounded-xl shadow hover:shadow-2xl transition overflow-hidden">
               @if($sneaker->image)
                       <img src=""
                              alt="{{ $sneaker->title }}"
                              class="w-full h-56 object-cover">
                        @else
                         <div class="w-full h-56 flex items-center justify-center bg-gray-200 text-gray-500">
                              Geen afbeelding
                         </div>
                            @endif


                <div class="p-6">
                    <h3 class="text-xl font-bold text-gray-800">{{ $sneaker->title }}</h3>
                    <p class="text-sm text-gray-500 mb-2">Maat: {{ $sneaker->size }}</p>
                    <p class="text-gray-700 mb-4">{{ $sneaker->description }}</p>
                    <p class="text-lg font-semibold text-blue-600">€{{ number_format($sneaker->price, 2) }}</p>

                    <!-- Edit -->
                    <a href="{{ route('verkopers.edit', $sneaker->id) }}" 
                       class="px-4 py-2 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600">Bewerken</a>

                    <!-- Delete -->
                    <form action="{{ route('verkopers.destroy', $sneaker->id) }}" method="POST" class="inline"
                          onsubmit="return confirm('Weet je zeker dat je deze sneaker wilt verwijderen?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">Verwijderen</button>
                    </form>
                </div>
            </div>
        @empty
            <p class="text-gray-500 text-lg">Nog geen sneakers toegevoegd.</p>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-10">
        {{ $sneakers->links('vendor.pagination.tailwind') }}
    </div>
</div>
@endsection
