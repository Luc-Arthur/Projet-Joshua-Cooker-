@extends('layouts.site')

@section('content')
    {{-- Acte 1 : Hero Artistique --}}
    <section class="relative pt-36 pb-24">
        @if ($photos->isNotEmpty())
            {{-- Fond d'écran flouté --}}
            <div class="absolute inset-0 -z-10 overflow-hidden">
                <img src="{{ asset('storage/' . $photos->first()->image_path) }}" alt="Fond héro"
                    class="w-full h-full object-cover blur-lg scale-110">
                <div class="absolute inset-0 bg-deep-black/60"></div>
            </div>
        @endif

        <div class="container mx-auto px-6 text-center text-cream-white">
            <h1 class="font-montserrat font-black text-5xl md:text-7xl tracking-wider">Joshua Cooker</h1>
            <p class="mt-4 text-lg md:text-xl opacity-90">Artiste, rêveur et passionné. Entre cuisine, images et émotions.
            </p>

            @if ($photos->isNotEmpty())
                <div class="mt-12 flex justify-center">
                    <div
                        class="w-48 h-48 md:w-64 md:h-64 rounded-full overflow-hidden shadow-2xl ring-4 ring-cream-white/70">
                        <img src="{{ asset('storage/' . $photos->first()->image_path) }}" alt="Portrait Joshua"
                            class="w-full h-full object-cover">
                    </div>
                </div>
            @endif
        </div>
    </section>

    {{-- Acte 2 : La Biographie --}}
    @if ($user && $user->bio)
        <section class="relative py-20 bg-cream-white">
            <div class="container mx-auto px-6 max-w-4xl">
                <div class="relative">
                    {{-- Formes artistiques en arrière-plan --}}
                    <div class="absolute -top-10 -left-10 w-56 h-56 bg-persil-green/20 rounded-full blur-3xl"></div>
                    <div class="absolute -bottom-10 -right-16 w-72 h-72 bg-subtle-gold/20 rounded-full blur-3xl"></div>

                    <div class="relative bg-white border border-neutral-200 rounded-2xl shadow-xl p-8 md:p-10">
                        <h2 class="text-3xl font-bold text-neutral-900 mb-6">Biographie</h2>
                        <div class="text-neutral-700 text-lg leading-relaxed space-y-4">
                            {!! nl2br(e($user->bio)) !!}
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- Acte 3a : Bibliographie --}}
    @if ($bibliographies->isNotEmpty())
        <section class="py-20 bg-white">
            <div class="container mx-auto px-6">
                <div class="text-center mb-12">
                    <h2 class="font-montserrat text-3xl md:text-4xl font-bold text-neutral-900">Bibliographie</h2>
                    <p class="mt-3 text-neutral-600">Sélection d’œuvres, projets et collaborations.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach ($bibliographies as $work)
                        <div
                            class="group bg-neutral-50 border border-neutral-200 rounded-xl overflow-hidden shadow-md hover:shadow-lg transition-shadow">
                            <div class="aspect-[4/3] overflow-hidden">
                                <img src="{{ asset('storage/' . $work->image_path) }}" alt="{{ $work->title }}"
                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                            </div>
                            <div class="p-5">
                                <h3 class="text-lg font-semibold text-neutral-900">{{ $work->title }}</h3>
                                <p class="mt-2 text-sm text-neutral-600 line-clamp-3">{{ $work->description }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Acte 3b : Galerie Biographie (Mosaïque + Likes) --}}
    @if ($photos->count() > 1)
        <section class="py-24 bg-cream-white">
            <div class="container mx-auto px-6">
                <div class="text-center mb-12">
                    <h2 class="font-montserrat text-3xl md:text-4xl font-bold text-neutral-900">Galerie</h2>
                    <p class="mt-3 text-neutral-600">Regards intimes, fragments de vie et d’inspiration.</p>
                </div>

                {{-- Masonry responsive --}}
                <div class="masonry">
                    @foreach ($photos->skip(1) as $photo)
                        <div class="masonry-item relative mb-4 group" x-data="{ liked: false, count: 0 }">
                            <img src="{{ asset('storage/' . $photo->image_path) }}" alt="{{ $photo->title }}"
                                class="w-full rounded-xl shadow-md object-cover">

                            {{-- Overlay titre --}}
                            <div class="absolute inset-0 rounded-xl bg-black/0 group-hover:bg-black/30 transition-colors">
                            </div>
                            <div
                                class="absolute bottom-3 left-3 right-16 opacity-0 group-hover:opacity-100 transition-opacity">
                                <h3 class="text-white text-sm font-medium drop-shadow">{{ $photo->title }}</h3>
                                @if ($photo->description)
                                    <p class="text-white/80 text-xs line-clamp-2">{{ $photo->description }}</p>
                                @endif
                            </div>

                            {{-- Like button --}}
                            <button @click="liked = !liked; count += liked ? 1 : -1"
                                class="absolute top-3 right-3 inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-full bg-white/90 text-neutral-800 shadow hover:bg-white transition">
                                <svg :class="liked ? 'text-rose-500' : 'text-neutral-500'" class="w-4 h-4"
                                    viewBox="0 0 20 20" fill="currentColor">
                                    <path
                                        d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 18.657l-6.828-6.829a4 4 0 010-5.656z" />
                                </svg>
                                <span class="text-xs font-medium" x-text="count"></span>
                            </button>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection

@push('styles')
    <style>
        /* Masonry simple via colonnes CSS */
        .masonry {
            column-count: 1;
            column-gap: 1rem;
        }

        @media (min-width: 640px) {
            .masonry {
                column-count: 2;
            }
        }

        @media (min-width: 1024px) {
            .masonry {
                column-count: 3;
            }
        }

        .masonry-item {
            break-inside: avoid;
        }

        /* Clamp util (si line-clamp non disponible) */
        .line-clamp-3 {
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    </style>
@endpush
