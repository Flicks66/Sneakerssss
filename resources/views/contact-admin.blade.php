@extends('layout')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-6">Contact Berichten Beheer</h1>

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

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Naam</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Bericht</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User (JOIN)</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Datum</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Acties</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($contacts as $contact)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $contact->naam }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $contact->email }}</td>
                        <td class="px-6 py-4 text-sm text-gray-900">{{ Str::limit($contact->bericht, 50) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            @if($contact->user_name)
                                {{ $contact->user_name }}<br>
                                <span class="text-xs">{{ $contact->user_email }}</span>
                            @else
                                <span class="text-gray-400">Geen gebruiker</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <form action="{{ route('contact.updateStatus', $contact->id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <select 
                                    name="status" 
                                    onchange="this.form.submit()"
                                    class="text-sm rounded px-2 py-1 
                                        @if($contact->status === 'nieuw') bg-yellow-100 text-yellow-800
                                        @elseif($contact->status === 'gelezen') bg-blue-100 text-blue-800
                                        @else bg-green-100 text-green-800
                                        @endif"
                                >
                                    <option value="nieuw" {{ $contact->status === 'nieuw' ? 'selected' : '' }}>Nieuw</option>
                                    <option value="gelezen" {{ $contact->status === 'gelezen' ? 'selected' : '' }}>Gelezen</option>
                                    <option value="afgehandeld" {{ $contact->status === 'afgehandeld' ? 'selected' : '' }}>Afgehandeld</option>
                                </select>
                            </form>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $contact->created_at->format('d-m-Y H:i') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            <button 
                                onclick="alert('Bericht:\n\n{{ addslashes($contact->bericht) }}')"
                                class="text-blue-600 hover:text-blue-900"
                            >
                                Bekijk volledig
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-4 text-center text-gray-500">
                            Geen contactberichten gevonden.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
