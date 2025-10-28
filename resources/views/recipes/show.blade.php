@extends('layouts.site')

@section('content')
    {{-- Split-screen immersif --}}
    <section class="grid grid-cols-1 md:grid-cols-2 min-h-screen">
        {{-- Colonne gauche : image sticky et zoom/parallaxe --}}
        <div class="relative md:sticky md:top-24 h-[42vh] md:h-[calc(100vh-8rem)] overflow-hidden recipe-left">
            @if ($recipe->image_path)
                <div class="absolute inset-0 bg-center bg-cover recipe-hero-image after:content-[''] after:absolute after:inset-0 after:bg-black/40"
                    style="background-image:url('{{ asset('storage/' . $recipe->image_path) }}')"></div>
            @endif
        </div>

        {{-- Colonne droite : contenu magazine --}}
        <div
            class="bg-cream-white dark:bg-neutral-900 border-l border-gray-200 dark:border-white/10 p-10 md:p-16 recipe-right">
            <div class="max-w-2xl">
                <h1
                    class="font-montserrat font-black text-3xl md:text-5xl text-neutral-900 dark:text-cream-white recipe-title">
                    {{ $recipe->title }}
                </h1>
                @if ($recipe->description)
                    <p class="mt-4 text-neutral-700 dark:text-neutral-300 leading-relaxed recipe-desc">
                        {{ $recipe->description }}
                    </p>
                @endif

                <div class="mt-6 flex flex-wrap items-center gap-3 text-sm text-neutral-600 dark:text-neutral-300">
                    @if ($recipe->duration_minutes)
                        <span class="inline-flex items-center gap-1"><span>⏱️</span>{{ $recipe->duration_minutes }}
                            min</span>
                    @endif
                    @if ($recipe->difficulty)
                        <span class="inline-flex items-center gap-1"><span>🔥</span>{{ $recipe->difficulty }}</span>
                    @endif
                    @if ($recipe->category)
                        <span
                            class="px-2 py-0.5 rounded-full bg-neutral-100 dark:bg-white/10 border text-neutral-700 dark:text-cream-white">
                            {{ $recipe->category }}
                        </span>
                    @endif
                </div>

                {{-- Bandeau infos rapides: temps total / couverts / difficulté --}}
                <div class="mt-6 recipe-section">
                    <div
                        class="grid grid-cols-2 sm:grid-cols-3 gap-3 p-4 rounded-xl bg-white/60 dark:bg-white/5 border border-white/40 dark:border-white/10 shadow-sm">
                        <div class="flex items-center gap-3">
                            <div
                                class="w-10 h-10 rounded-lg bg-persil-green/10 text-persil-green flex items-center justify-center">
                                ⏱️</div>
                            <div>
                                <div class="text-xs uppercase tracking-wide text-neutral-500 dark:text-neutral-400">Temps
                                    total</div>
                                <div class="font-semibold text-neutral-900 dark:text-cream-white">
                                    {{ $recipe->duration_minutes ? $recipe->duration_minutes . ' min' : '—' }}</div>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <div
                                class="w-10 h-10 rounded-lg bg-persil-green/10 text-persil-green flex items-center justify-center">
                                👥</div>
                            <div>
                                <div class="text-xs uppercase tracking-wide text-neutral-500 dark:text-neutral-400">Couverts
                                </div>
                                <div class="font-semibold text-neutral-900 dark:text-cream-white">
                                    {{ $recipe->servings ?? '—' }}</div>
                            </div>
                        </div>
                        <div class="hidden sm:flex items-center gap-3">
                            <div
                                class="w-10 h-10 rounded-lg bg-persil-green/10 text-persil-green flex items-center justify-center">
                                🔥</div>
                            <div>
                                <div class="text-xs uppercase tracking-wide text-neutral-500 dark:text-neutral-400">
                                    Difficulté</div>
                                <div class="font-semibold text-neutral-900 dark:text-cream-white">
                                    {{ $recipe->difficulty ?? '—' }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Actions --}}
                <div class="mt-6 flex items-center gap-3">
                    <button onclick="window.print()"
                        class="px-4 py-2 rounded-lg border border-neutral-300 dark:border-white/20 text-neutral-700 dark:text-cream-white hover:bg-neutral-100 dark:hover:bg-white/10 transition">🖨️
                        Imprimer la recette</button>
                    <button id="share-recipe"
                        class="px-4 py-2 rounded-lg bg-persil-green text-deep-black font-semibold hover:scale-110 transition">Partager</button>
                    <a href="https://wa.me/?text={{ urlencode($recipe->title . ' - ' . url()->current()) }}" target="_blank"
                        class="px-4 py-2 rounded-lg bg-emerald-500 text-white hover:scale-110 transition">WhatsApp</a>
                    <a href="https://www.instagram.com/" target="_blank"
                        class="px-4 py-2 rounded-lg bg-pink-500 text-white hover:scale-110 transition">Instagram</a>
                </div>

                {{-- Ingrédients --}}
                @if (!empty($recipe->ingredients))
                    <div class="mt-10 recipe-section">
                        <h2 class="text-2xl font-semibold text-neutral-900 dark:text-cream-white">Ingrédients</h2>
                        <ul class="mt-4 space-y-2">
                            @foreach (preg_split("/(\r\n|\n|\r)/", $recipe->ingredients) as $line)
                                @if (strlen(trim($line)))
                                    <li class="flex items-start gap-2 ingredient-item">
                                        <span class="mt-0.5">🍃</span>
                                        <span class="text-neutral-800 dark:text-neutral-200">{{ trim($line) }}</span>
                                    </li>
                                @endif
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Préparation --}}
                @if (!empty($recipe->steps))
                    <div class="mt-10 recipe-section">
                        <h2 class="text-2xl font-semibold text-neutral-900 dark:text-cream-white">Préparation</h2>
                        <ol class="mt-4 pl-6 recipe-steps space-y-2 list-decimal">
                            @foreach (preg_split("/(\r\n|\n|\r)/", $recipe->steps) as $line)
                                @if (strlen(trim($line)))
                                    <li class="text-neutral-800 dark:text-neutral-200">{{ trim($line) }}</li>
                                @endif
                            @endforeach
                        </ol>
                        <blockquote class="mt-6 italic text-neutral-600 dark:text-neutral-300">“La cuisine, c’est de l’amour
                            visible.”</blockquote>
                    </div>
                @endif

                <div class="mt-10">
                    <a href="{{ route('recipes.index') }}"
                        class="inline-block px-5 py-2.5 rounded-lg border border-neutral-300 dark:border-white/20 text-neutral-700 dark:text-cream-white hover:bg-neutral-100 dark:hover:bg-white/10 transition">←
                        Retour aux recettes</a>
                </div>
            </div>
        </div>
    </section>
    @push('styles')
        <style>
            /* Style marqueurs des étapes */
            .recipe-steps>li::marker {
                color: #00a86b;
                font-weight: 700;
                font-size: 1.2rem;
            }

            @media print {

                header,
                nav,
                footer,
                .no-print {
                    display: none !important;
                }

                img {
                    max-height: 200px;
                    object-fit: cover;
                }

                a {
                    text-decoration: none;
                    color: #000;
                }

                body {
                    background: #fff;
                }
            }
        </style>
    @endpush
@endsection
