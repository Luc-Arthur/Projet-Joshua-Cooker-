<section>
    <header>
        {{-- On adapte les styles au thème sombre --}}
        <h2 class="text-lg font-medium text-cream-white">
            Informations du Profil
        </h2>

        <p class="mt-1 text-sm text-gray-400">
            Mettez à jour les informations de votre profil et votre biographie.
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        {{-- Champ Nom --}}
        <div>
            <label for="name" class="block text-sm font-medium text-gray-300">Nom</label>
            <input id="name" name="name" type="text" class="mt-1 block w-full bg-white/5 border-white/10 rounded-md shadow-sm text-cream-white" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        {{-- Champ Email --}}
        <div>
            <label for="email" class="block text-sm font-medium text-gray-300">Email</label>
            <input id="email" name="email" type="email" class="mt-1 block w-full bg-white/5 border-white/10 rounded-md shadow-sm text-cream-white" value="{{ old('email', $user->email) }}" required autocomplete="username" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                {{-- ... (la logique de vérification de l'email reste la même) ... --}}
            @endif
        </div>
        
        {{-- ======================================= --}}
        {{-- ===== NOTRE NOUVEAU CHAMP BIOGRAPHIE ===== --}}
        {{-- ======================================= --}}
        <div>
            <label for="bio" class="block text-sm font-medium text-gray-300">Biographie</label>
            <textarea id="bio" name="bio" rows="5" class="mt-1 block w-full bg-white/5 border-white/10 rounded-md shadow-sm text-cream-white">{{ old('bio', $user->bio) }}</textarea>
            <x-input-error class="mt-2" :messages="$errors->get('bio')" />
        </div>
        {{-- ======================================= --}}
        {{-- ======================================= --}}

        <div class="flex items-center gap-4">
            <button type="submit" class="px-6 py-2 bg-persil-green text-deep-black font-semibold rounded-lg hover:bg-persil-green/80 transition">
                Enregistrer
            </button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-gray-400"
                >Enregistré.</p>
            @endif
        </div>
    </form>
</section>