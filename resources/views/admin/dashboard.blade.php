<x-admin-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-2xl text-cream-white tracking-wide">
                Tableau de Bord
            </h2>
            <p class="text-persil-green font-medium text-sm uppercase tracking-widest">
                Espace Administration
            </p>
        </div>
    </x-slot>

    <div class="py-12 bg-gradient-to-b from-deep-black via-black to-gray-900 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-10">

            <!-- Message de bienvenue -->
            <div class="bg-black/40 backdrop-blur-md border border-white/10 rounded-2xl shadow-xl p-8 text-center text-cream-white">
                <h3 class="text-3xl font-semibold">
                    Bonjour, <span class="text-persil-green">{{ Auth::user()->name }}</span> 👋
                </h3>
                <p class="mt-3 text-gray-300">
                    Bienvenue dans votre espace de gestion <br>
                    Gérez vos <span class="font-medium text-persil-green">recettes</span> et <span class="font-medium text-persil-green">événements</span> en toute simplicité.
                </p>
            </div>

            <!-- Cartes de statistiques -->
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-8">

                <!-- Carte Recettes -->
                <div class="group bg-gradient-to-br from-gray-800/70 to-gray-900/70 border border-white/10 rounded-2xl p-6 shadow-lg hover:shadow-persil-green/40 hover:scale-[1.02] transition-all duration-300">
                    <div class="flex justify-between items-center">
                        <h4 class="text-lg font-semibold text-cream-white">Recettes</h4>
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-persil-green group-hover:rotate-12 transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3" />
                        </svg>
                    </div>
                    <p class="mt-4 text-4xl font-bold text-white">{{ $recipeCount }}</p>
                    <p class="text-sm text-gray-400">recettes publiées</p>
                    <div class="mt-6">
                        <a href="{{ route('admin.recipes.create') }}"
                           class="inline-flex items-center gap-2 px-5 py-2.5 bg-persil-green/90 hover:bg-persil-green text-black font-semibold rounded-lg transition-all duration-300">
                            <span>+ Ajouter une Recette</span>
                        </a>
                    </div>
                </div>

                <!-- Carte Événements -->
                <div class="group bg-gradient-to-br from-gray-800/70 to-gray-900/70 border border-white/10 rounded-2xl p-6 shadow-lg hover:shadow-persil-green/40 hover:scale-[1.02] transition-all duration-300">
                    <div class="flex justify-between items-center">
                        <h4 class="text-lg font-semibold text-cream-white">Événements</h4>
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-persil-green group-hover:rotate-12 transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10m-12 9h14a2 2 0 002-2V7a2 2 0 00-2-2H6a2 2 0 00-2 2v11a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <p class="mt-4 text-4xl font-bold text-white">{{ $upcomingEventCount }}</p>
                    <p class="text-sm text-gray-400">événements à venir</p>
                    <div class="mt-6">
                        <a href="{{ route('admin.events.create') }}"
                           class="inline-flex items-center gap-2 px-5 py-2.5 bg-persil-green/90 hover:bg-persil-green text-black font-semibold rounded-lg transition-all duration-300">
                            <span>+ Créer un Événement</span>
                        </a>
                    </div>
                </div>

                <!-- Carte optionnelle : Statistiques générales -->
                <div class="group bg-gradient-to-br from-gray-800/70 to-gray-900/70 border border-white/10 rounded-2xl p-6 shadow-lg hover:shadow-persil-green/40 hover:scale-[1.02] transition-all duration-300">
                    <div class="flex justify-between items-center">
                        <h4 class="text-lg font-semibold text-cream-white">Performances</h4>
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-persil-green group-hover:rotate-12 transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 12h2m-2 4h2m-6-8h8l-1 12H8L7 8z" />
                        </svg>
                    </div>
                    <p class="mt-4 text-4xl font-bold text-white">95%</p>
                    <p class="text-sm text-gray-400">Taux d’engagement</p>
                    <div class="mt-6">
                        <a href="#"
                           class="inline-flex items-center gap-2 px-5 py-2.5 bg-persil-green/90 hover:bg-persil-green text-black font-semibold rounded-lg transition-all duration-300">
                            <span>Voir les Détails</span>
                        </a>
                    </div>
                </div>

            </div>

        </div>
    </div>
</x-admin-layout>
