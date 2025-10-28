<div>
    <form wire:submit.prevent="update">

        {{-- PARTIE 1 : INFORMATIONS GÉNÉRALES --}}
        <div class="bg-white p-6 rounded-lg shadow-md mb-8">
            <h3 class="text-lg font-semibold mb-4">Informations Générales</h3>

            <!-- Titre de l'événement -->
            <div>
                <label for="title" class="block font-medium text-sm text-gray-700">Titre de l'événement</label>
                <input id="title" wire:model.defer="title" type="text"
                    class="block mt-1 w-full rounded-md shadow-sm border-gray-300">
                @error('title')
                    <span class="text-red-500 text-xs">{{ $message }}</span>
                @enderror
            </div>

            <!-- Affiche Principale -->
            <div class="mt-4">
                <label for="main_image_path" class="block font-medium text-sm text-gray-700">Affiche Principale</label>
                <input id="main_image_path" wire:model.defer="main_image_path" type="file" class="block mt-1 w-full">
                @error('main_image_path')
                    <span class="text-red-500 text-xs">{{ $message }}</span>
                @enderror
            </div>

            <!-- Organisateurs -->
            <div class="mt-4">
                <label for="organizers" class="block font-medium text-sm text-gray-700">Organisateurs</label>
                <input id="organizers" wire:model.defer="organizers" type="text"
                    class="block mt-1 w-full rounded-md shadow-sm border-gray-300">
            </div>

            <!-- Sponsors -->
            <div class="mt-4">
                <label for="sponsors" class="block font-medium text-sm text-gray-700">Sponsors</label>
                <input id="sponsors" wire:model.defer="sponsors" type="text"
                    class="block mt-1 w-full rounded-md shadow-sm border-gray-300">
            </div>
            <!-- Dans edit-event.blade.php -->
            <div class="mt-4">
                <!-- Dans edit-event.blade.php -->
                <select wire:model.defer="status">
                    <option value="upcoming">À venir</option>
                    <option value="past">Passé</option>
                    <option value="cancelled">Annulé</option>
                </select>
            </div>
        </div>

        {{-- PARTIE 2 : PROGRAMME DYNAMIQUE --}}
        <div class="bg-white p-6 rounded-lg shadow-md">
            <h3 class="text-lg font-semibold mb-4">Programme de l'Événement</h3>

            @foreach ($schedules as $index => $schedule)
                <div class="border-t pt-4 mt-4" wire:key="schedule-{{ $index }}">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Titre de la ligne -->
                        <div>
                            <label for="schedule_{{ $index }}_title"
                                class="block font-medium text-sm text-gray-700">Titre de la ligne (ex: Grand
                                Public)</label>
                            <input id="schedule_{{ $index }}_title"
                                wire:model.defer="schedules.{{ $index }}.title" type="text"
                                class="block mt-1 w-full rounded-md shadow-sm border-gray-300">
                            @error('schedules.' . $index . '.title')
                                <span class="text-red-500 text-xs">{{ $message }}</span>
                            @enderror
                        </div>
                        <!-- Date -->
                        <div>
                            <label for="schedule_{{ $index }}_date"
                                class="block font-medium text-sm text-gray-700">Date</label>
                            <input id="schedule_{{ $index }}_date"
                                wire:model.defer="schedules.{{ $index }}.date" type="date"
                                class="block mt-1 w-full rounded-md shadow-sm border-gray-300">
                        </div>
                        <!-- Lieu -->
                        <div class="md:col-span-2">
                            <label for="schedule_{{ $index }}_location"
                                class="block font-medium text-sm text-gray-700">Lieu</label>
                            <input id="schedule_{{ $index }}_location"
                                wire:model.defer="schedules.{{ $index }}.location_name" type="text"
                                class="block mt-1 w-full rounded-md shadow-sm border-gray-300">
                        </div>
                        <!-- Prix -->
                        <div>
                            <label for="schedule_{{ $index }}_price"
                                class="block font-medium text-sm text-gray-700">Prix</label>
                            <input id="schedule_{{ $index }}_price"
                                wire:model.defer="schedules.{{ $index }}.price_info" type="text"
                                class="block mt-1 w-full rounded-md shadow-sm border-gray-300">
                        </div>
                    </div>
                    <div class="text-right mt-4">
                        <button type="button" wire:click.prevent="removeSchedule({{ $index }})"
                            class="text-red-600 hover:text-red-900 text-sm">Supprimer cette date</button>
                    </div>
                </div>
            @endforeach

            <div class="mt-4">
                <button type="button" wire:click.prevent="addSchedule"
                    class="bg-gray-200 text-gray-700 font-bold py-2 px-4 rounded text-sm">+ Ajouter une date au
                    programme</button>
            </div>
        </div>

        {{-- BOUTON DE SAUVEGARDE FINAL --}}
        <div class="flex items-center justify-end mt-8">
            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                Mettre à Jour l'Événement
            </button>
        </div>
    </form>
</div>
