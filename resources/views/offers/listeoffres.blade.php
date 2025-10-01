<x-app-layout>
    <div class="max-w-7xl mx-auto px-6 py-10">
        <h2 class="text-3xl font-bold text-gray-800 mb-10 text-center">
            🎓 Opportunités de Mobilité Étudiante
        </h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($offers as $offer)
                <div class="bg-white shadow-xl rounded-2xl overflow-hidden hover:shadow-2xl transition transform hover:-translate-y-2">
                    <!-- Header -->
                    <div class="bg-gradient-to-r from-indigo-500 to-purple-600 p-4">
                        <h3 class="text-xl font-bold text-white truncate">{{ $offer->title }}</h3>
                        <p class="text-sm text-indigo-100">{{ $offer->company }}</p>
                    </div>

                    <!-- Body -->
                    <div class="p-6">
                        <p class="text-gray-600 mb-3"><span class="font-semibold">📍 Lieu :</span> {{ $offer->location }}</p>
                        <p class="text-gray-600 mb-3"><span class="font-semibold">⏳ Durée :</span> {{ $offer->duration }}</p>
                        <p class="text-gray-500 text-sm line-clamp-3">{{ $offer->description }}</p>
                    </div>

                    <!-- Footer -->
                    <div class="p-4 flex justify-between items-center border-t">
                        <a href="" 
                           class="px-4 py-2 text-sm rounded-lg bg-blue-500 text-white font-semibold hover:bg-blue-600 transition">
                            Voir
                        </a>
                        <a href="" 
                           class="px-4 py-2 text-sm rounded-lg bg-yellow-500 text-white font-semibold hover:bg-yellow-600 transition">
                            Modifier
                        </a>
                        <form action="" method="POST" onsubmit="return confirm('Voulez-vous vraiment supprimer cette offre ?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    class="px-4 py-2 text-sm rounded-lg bg-red-500 text-white font-semibold hover:bg-red-600 transition">
                                Supprimer
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</x-app-layout>
