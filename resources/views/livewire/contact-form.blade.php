<div>
    @if ($successMessage)
        <div class="bg-green-100 border-l-4 border-green-500 rounded-xl p-5 text-green-900 contact-success">
            <p class="font-medium">{{ $successMessage }}</p>
        </div>
    @else
        <form wire:submit.prevent="submit" class="p-8 text-cream-white relative overflow-hidden contact-form">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="relative contact-field">
                    <input wire:model.live="name" id="name" type="text" placeholder=" "
                        class="peer block w-full bg-white/5 border-white/10 rounded-md text-cream-white pr-10 focus:ring-2 focus:ring-persil-green/70 focus:border-persil-green/70" />
                    <label for="name"
                        class="pointer-events-none absolute left-3 top-2.5 text-gray-300 transition-all peer-placeholder-shown:top-2.5 peer-placeholder-shown:text-base peer-focus:-top-3 peer-focus:text-xs peer-focus:text-persil-green bg-transparent">Votre
                        Nom</label>
                    <div class="absolute right-3 top-3">
                        @if (strlen($name))
                            @if ($errors->has('name'))
                                <svg class="w-5 h-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd"
                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 10-1.414-1.414L10 8.586 8.707 7.293z"
                                        clip-rule="evenodd" />
                                </svg>
                            @else
                                <svg class="w-5 h-5 text-emerald-400" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd"
                                        d="M16.707 5.293a1 1 0 00-1.414-1.414L7 12.172 4.707 9.879a1 1 0 10-1.414 1.414l3 3a1 1 0 001.414 0l8-8z"
                                        clip-rule="evenodd" />
                                </svg>
                            @endif
                        @endif
                    </div>
                    @error('name')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div class="relative contact-field">
                    <input wire:model.live.debounce.300ms="email" id="email" type="email" placeholder=" "
                        class="peer block w-full bg-white/5 border-white/10 rounded-md text-cream-white pr-10 focus:ring-2 focus:ring-persil-green/70 focus:border-persil-green/70" />
                    <label for="email"
                        class="pointer-events-none absolute left-3 top-2.5 text-gray-300 transition-all peer-placeholder-shown:top-2.5 peer-placeholder-shown:text-base peer-focus:-top-3 peer-focus:text-xs peer-focus:text-persil-green">Votre
                        Email</label>
                    <div class="absolute right-3 top-3">
                        @if (strlen($email))
                            @if ($errors->has('email'))
                                <svg class="w-5 h-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd"
                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 10-1.414-1.414L10 8.586 8.707 7.293z"
                                        clip-rule="evenodd" />
                                </svg>
                            @else
                                <svg class="w-5 h-5 text-emerald-400" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd"
                                        d="M16.707 5.293a1 1 0 00-1.414-1.414L7 12.172 4.707 9.879a1 1 0 10-1.414 1.414l3 3a1 1 0 001.414 0l8-8z"
                                        clip-rule="evenodd" />
                                </svg>
                            @endif
                        @endif
                    </div>
                    @error('email')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div class="relative md:col-span-2 contact-field">
                    <input wire:model.live="subject" id="subject" type="text" placeholder=" "
                        class="peer block w-full bg-white/5 border-white/10 rounded-md text-cream-white focus:ring-2 focus:ring-persil-green/70 focus:border-persil-green/70" />
                    <label for="subject"
                        class="pointer-events-none absolute left-3 top-2.5 text-gray-300 transition-all peer-placeholder-shown:top-2.5 peer-placeholder-shown:text-base peer-focus:-top-3 peer-focus:text-xs peer-focus:text-persil-green">Sujet
                        (optionnel)</label>
                    @error('subject')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div class="relative md:col-span-2 contact-field">
                    <textarea wire:model.live="message" id="message" rows="6" placeholder=" "
                        class="peer block w-full bg-white/5 border-white/10 rounded-md text-cream-white pr-10 focus:ring-2 focus:ring-persil-green/70 focus:border-persil-green/70"></textarea>
                    <label for="message"
                        class="pointer-events-none absolute left-3 top-2.5 text-gray-300 transition-all peer-placeholder-shown:top-2.5 peer-placeholder-shown:text-base peer-focus:-top-3 peer-focus:text-xs peer-focus:text-persil-green">Votre
                        Message</label>
                    <div class="absolute right-3 top-3">
                        @if (strlen($message))
                            @if ($errors->has('message'))
                                <svg class="w-5 h-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd"
                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 10-1.414-1.414L10 8.586 8.707 7.293z"
                                        clip-rule="evenodd" />
                                </svg>
                            @else
                                <svg class="w-5 h-5 text-emerald-400" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd"
                                        d="M16.707 5.293a1 1 0 00-1.414-1.414L7 12.172 4.707 9.879a1 1 0 10-1.414 1.414l3 3a1 1 0 001.414 0l8-8z"
                                        clip-rule="evenodd" />
                                </svg>
                            @endif
                        @endif
                    </div>
                    @error('message')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mt-6 flex justify-end">
                <button type="submit" wire:loading.attr="disabled"
                    class="inline-flex items-center gap-2 px-6 py-3 rounded-xl shadow-md bg-persil-green text-deep-black font-semibold hover:bg-persil-green/90 focus:ring focus:ring-persil-green/30 transition">
                    <span wire:loading.remove wire:target="submit">Envoyer</span>
                    <span wire:loading wire:target="submit" class="inline-flex items-center gap-2">
                        <svg class="animate-spin h-4 w-4 text-deep-black" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                        </svg>
                        Envoi en cours…
                    </span>
                </button>
            </div>
        </form>
    @endif
</div>
