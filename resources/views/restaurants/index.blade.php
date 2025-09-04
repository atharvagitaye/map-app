<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Restaurant Finder</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center p-6">

    <div class="w-full max-w-3xl">
        <h1 class="text-3xl font-bold text-center text-gray-800 mb-8">
            🍴 Restaurant Finder
        </h1>

        <div class="bg-white shadow-md rounded-xl p-6 mb-8">
            <form method="POST" action="{{ route('restaurants.search') }}" class="flex gap-3">
                @csrf
                <input type="text" name="city" placeholder="Enter city"
                       value="{{ old('city') }}"
                       class="flex-grow px-4 py-2 border rounded-lg focus:ring focus:ring-blue-300"
                       required>
                <button type="submit"
                        class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700 transition">
                    Search
                </button>
            </form>

            @if ($errors->any())
                <div class="mt-4 text-red-600">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>

        <!-- Results -->
        @isset($restaurants)
            <h2 class="text-2xl font-semibold text-gray-700 mb-4 text-center">
                Top Restaurants in {{ $city }}
            </h2>

            <div class="grid gap-6 md:grid-cols-2">
                @forelse($restaurants as $restaurant)
                    <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
                        <h3 class="text-xl font-bold text-gray-900 mb-2">
                            {{ $restaurant['displayName']['text'] ?? 'N/A' }}
                        </h3>
                        <p class="text-gray-600 mb-1">
                            📍 {{ $restaurant['formattedAddress'] ?? 'N/A' }}
                        </p>
                        <p class="text-yellow-600 font-medium">
                            ⭐ Rating: {{ $restaurant['rating'] ?? 'N/A' }}
                        </p>
                    </div>
                @empty
                    <p class="text-gray-500 text-center">No restaurants found.</p>
                @endforelse
            </div>
        @endisset
    </div>
</body>
</html>
