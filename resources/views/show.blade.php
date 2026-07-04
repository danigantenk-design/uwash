<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $movie['title'] }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-red-900 text-white p-8">
    
    <div class="max-w-4xl mx-auto mt-10">
        <a href="/" class="text-gray-400 hover:text-white mb-6 inline-block">&larr; Kembali</a>
        
        <div class="flex flex-col md:flex-row gap-8 bg-red-800 p-6 rounded-lg border border-gray-700 shadow-xl">
            <!-- Poster -->
            <div class="w-full md:w-1/3">
                <img src="{{ $movie['poster'] }}" alt="{{ $movie['title'] }}" class="w-full rounded-md shadow-lg">
            </div>
            
            <!-- Informasi Film -->
            <div class="w-full md:w-2/3 flex flex-col justify-center">
                <h1 class="text-4xl font-bold mb-2">{{ $movie['title'] }} <span class="text-xl text-gray-400 font-normal">({{ $movie['year'] }})</span></h1>
                <p class="text-lg text-gray-300 mb-6">Directed by <span class="font-semibold text-white">{{ $movie['director'] }}</span></p>
                
                <h3 class="text-xl font-semibold mb-2">Synopsis</h3>
                <p class="text-gray-300 leading-relaxed">{{ $movie['synopsis'] }}</p>
            </div>
        </div>
    </div>

</body>
</html>