@extends('layouts.site')

@section('content')
    <header class="relative py-24 overflow-hidden">
        <div class="absolute inset-0 -z-10">
            <div class="w-full h-full bg-gradient-to-b from-deep-black via-black to-gray-900"></div>
        </div>
        <div class="container mx-auto px-6 text-center text-cream-white">
            <h1 class="font-montserrat font-black text-4xl md:text-5xl">Toutes les Recettes 🍽️</h1>
            <p class="mt-4 opacity-90">“Explorez les créations qui éveillent vos sens.”</p>
            <div class="w-24 h-1 bg-persil-green mx-auto mt-6 reveal-line"></div>
        </div>
    </header>

    <section class="py-16 bg-gradient-to-b from-deep-black via-black to-gray-900">
        <div class="container mx-auto px-6 text-cream-white">
            @livewire('recipe-list')
        </div>
    </section>
@endsection
