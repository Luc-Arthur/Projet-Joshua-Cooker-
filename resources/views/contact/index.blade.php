@extends('layouts.site')

@section('content')
    <header class="relative py-28 md:py-40 overflow-hidden contact-hero">
        <div class="absolute inset-0 -z-10 overflow-hidden">
            <video autoplay loop muted playsinline class="w-full h-full object-cover">
                <source src="https://videos.pexels.com/video-files/2863610/2863610-uhd_2560_1440_25fps.mp4" type="video/mp4">
            </video>
            <div class="absolute inset-0 bg-black/60 mix-blend-overlay"></div>
        </div>
        <div class="container mx-auto px-6 text-center text-cream-white">
            <h1 class="font-montserrat font-black text-4xl md:text-5xl contact-hero-title">Une question ? Un projet ?</h1>
            <p class="mt-4 text-lg opacity-90 contact-hero-subtitle">J'adore échanger avec les passionnés. Laissez-moi un
                message, je vous lis.</p>
            <div class="mt-8 flex items-center justify-center gap-6">
                <a href="{{ $social['tiktok'] ?? '#' }}"
                    class="inline-flex items-center gap-2 px-4 py-2 bg-white/10 hover:bg-white/20 rounded-lg transition">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor">
                        <path
                            d="M12.915 3h3.037c.33 1.568 1.41 2.906 2.864 3.6a7.2 7.2 0 001.269.45v3.076c-.98-.04-1.95-.23-2.864-.56v4.79a6.316 6.316 0 11-6.316-6.316c.22 0 .44.012.655.036V12.7a2.84 2.84 0 00-.655-.074 2.24 2.24 0 102.24 2.24V3z" />
                    </svg>
                    TikTok
                </a>
                <a href="{{ $social['instagram'] ?? '#' }}"
                    class="inline-flex items-center gap-2 px-4 py-2 bg-white/10 hover:bg-white/20 rounded-lg transition">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor">
                        <path
                            d="M7 2h10a5 5 0 015 5v10a5 5 0 01-5 5H7a5 5 0 01-5-5V7a5 5 0 015-5zm5 5a5 5 0 100 10 5 5 0 000-10zm6.5-.25a1.25 1.25 0 11-2.5 0 1.25 1.25 0 012.5 0z" />
                    </svg>
                    Instagram
                </a>
            </div>
        </div>
    </header>

    <section class="py-16 bg-white">
        <div class="container mx-auto px-6 grid grid-cols-1 lg:grid-cols-2 gap-10">
            <div>
                <div class="bg-neutral-50 border border-neutral-200 rounded-2xl shadow p-6 md:p-8 reveal-section">
                    <h2 class="text-2xl font-semibold text-neutral-900">Informations</h2>
                    <ul class="mt-4 space-y-2 text-neutral-700">
                        @if ($admin)
                            <li><strong>Nom:</strong> {{ $admin->name }}</li>
                            <li><strong>Email:</strong> {{ $admin->email }}</li>
                            @if (!empty($admin->bio))
                                <li class="pt-2 text-sm text-neutral-600">{{ Str::limit($admin->bio, 140) }}</li>
                            @endif
                        @else
                            <li>Envoyez-nous un message via le formulaire ci-contre.</li>
                        @endif
                    </ul>
                </div>
            </div>

            <div>
                <div
                    class="bg-white/20 backdrop-blur-md border border-white/10 shadow-lg rounded-2xl hover:scale-[1.01] transition-transform contact-form-container reveal-section">
                    @livewire('contact-form')
                </div>
            </div>
        </div>
    </section>
@endsection
