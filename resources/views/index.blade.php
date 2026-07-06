<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Film</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-red-900 text-white p-8">
    
    <div class="max-w-7xl mx-auto">
        <h1 class="text-3xl font-bold mb-8 text-center">Popular films by Dani</h1>
        
        <!-- Grid Layout -->
        <div class="grid grid-cols-2 md:grid-cols-5 gap-6">
            @foreach($movies as $movie)
                <a href="/movie/{{ $movie['id'] }}" class="group block transition-transform transform hover:scale-105">
                    <img src="{{ $movie['poster'] }}" alt="{{ $movie['title'] }}" class="w-full rounded-md shadow-lg border border-gray-700 group-hover:border-gray-400">
                </a>
            @endforeach
        </div>
    </div>

</body>
</html>