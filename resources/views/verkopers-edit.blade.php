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

    {{-- Gekoppelde Contactpersonen sectie met JOIN data --}}
    <div class="mt-10">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-2xl font-bold">Gekoppelde Contactpersonen</h2>
            <a href="{{ route('verkopers.manageContactpersonen', $sneaker->id) }}" class="bg-green-600 hover:bg-green-700 text-white font-semibold py-2 px-4 rounded-md">
                Contactpersonen Beheren
            </a>
        </div>

        @if($gekoppeldeContactpersonen->count() > 0)
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Naam</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Telefoonnummer</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Bedrijf</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Gekoppeld op</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Acties</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($gekoppeldeContactpersonen as $contactpersoon)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    {{ $contactpersoon->naam }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $contactpersoon->email }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $contactpersoon->telefoonnummer }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $contactpersoon->bedrijf ?? '-' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ \Carbon\Carbon::parse($contactpersoon->gekoppeld_op)->format('d-m-Y H:i') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    <form action="{{ route('verkopers.detachContactpersoon', [$sneaker->id, $contactpersoon->id]) }}" method="POST" onsubmit="return confirm('Weet je zeker dat je deze koppeling wilt verwijderen?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900">
                                            Verwijder koppeling
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="bg-gray-50 border border-gray-200 rounded-lg p-6 text-center">
                <p class="text-gray-600">Geen contactpersonen gekoppeld aan deze sneaker.</p>
                <a href="{{ route('verkopers.manageContactpersonen', $sneaker->id) }}" class="text-blue-600 hover:underline mt-2 inline-block">
                    Koppel nu contactpersonen
                </a>
            </div>
        @endif

        <div class="mt-4 bg-blue-50 border border-blue-200 rounded-lg p-4">
            <p class="text-sm text-blue-800">
                <strong>📊 JOIN Query:</strong> Deze tabel toont data uit de contactpersonen tabel gekoppeld via de contactpersoon_sneaker pivot tabel.
            </p>
        </div>
    </div>
</div>
@endsection
