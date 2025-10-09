<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sneakness</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body class="bg-gray-100 flex flex-col min-h-screen">

    <!-- NAVBAR -->
    <header class="bg-white shadow-md">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
        <!-- Brand name -->
        <a href="{{ url('/') }}" class="text-2xl font-extrabold text-blue-600">Sneakerss</a>

        <!-- Navigation -->
        <nav class="space-x-6">
            <a href="{{ url('/') }}" class="text-gray-700 hover:text-blue-600">Home</a>
            <a href="{{ route('verkopers.index') }}" class="text-gray-700 hover:text-blue-600">Verkopers</a>
            <a href="{{ route('contactpersonen.index') }}" class="text-gray-700 hover:text-blue-600">Contactpersonen</a>
        </nav>
    </div>
</header>


    <!-- MAIN CONTENT -->
    <main class="flex-grow max-w-7xl mx-auto px-6 py-10">
        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer class="bg-gray-900 text-gray-300 py-6 mt-10">
        <div class="max-w-7xl mx-auto px-6 flex flex-col md:flex-row justify-between items-center">
            <p>&copy; {{ date('Y') }} Sneakness. Alle rechten voorbehouden.</p>

            <div class="flex space-x-6 mt-4 md:mt-0">
                <a href="#" class="hover:text-white">Facebook</a>
                <a href="#" class="hover:text-white">Instagram</a>
                <a href="#" class="hover:text-white">Twitter</a>
            </div>
        </div>
    </footer>

</body>
</html>
