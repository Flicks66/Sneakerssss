@extends('layout')

@section('content')
<div class="max-w-3xl mx-auto px-6 py-10">
    <h1 class="text-3xl font-bold mb-6">Sneaker Bewerken</h1>

    @if($errors->any())
        <div class="mb-6 p-4 bg-red-500 text-white rounded-lg">
            <ul class="list-disc pl-6">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('verkopers.update', $sneaker->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <div>
            <label for="title" class="block font-semibold">Titel</label>
            <input type="text" name="title" value="{{ old('title', $sneaker->title) }}" class="w-full border rounded-lg p-2">
        </div>

        <div>
            <label for="size" class="block font-semibold">Maat</label>
            <input type="text" name="size" value="{{ old('size', $sneaker->size) }}" class="w-full border rounded-lg p-2">
        </div>

        <div>
            <label for="description" class="block font-semibold">Beschrijving</label>
            <textarea name="description" class="w-full border rounded-lg p-2">{{ old('description', $sneaker->description) }}</textarea>
        </div>

        <div>
            <label for="price" class="block font-semibold">Prijs (€)</label>
            <input type="number" step="0.01" name="price" value="{{ old('price', $sneaker->price) }}" class="w-full border rounded-lg p-2">
        </div>

        <div>
            <label for="image" class="block font-semibold">Nieuwe Afbeelding (optioneel)</label>
            <input type="file" name="image">
            @if($sneaker->image)
                <p class="text-sm text-gray-500 mt-1">Huidige afbeelding: <img src="{{ asset('storage/'.$sneaker->image) }}" class="h-20 mt-2"></p>
            @endif
        </div>

        <button type="submit" class="px-6 py-3 bg-blue-600 text-white font-semibold rounded-lg shadow hover:bg-blue-700">
            Opslaan
        </button>
    </form>
</div>
@endsection
