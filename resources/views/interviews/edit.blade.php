<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Modifier Entretien') }} : {{ $application->company_name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    
                    <form method="POST" action="{{ route('applications.interviews.update', [$application, $interview]) }}">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <!-- Type d'entretien -->
                            <div>
                                <x-input-label for="type" value="{{ __('Type d\'entretien') }}" />
                                <select id="type" name="type" class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm" required>
                                    <option value="téléphone" @selected(old('type', $interview->type) == 'téléphone')>Téléphone</option>
                                    <option value="technique" @selected(old('type', $interview->type) == 'technique')>Technique</option>
                                    <option value="RH" @selected(old('type', $interview->type) == 'RH')>Ressources Humaines</option>
                                    <option value="sur site" @selected(old('type', $interview->type) == 'sur site')>Sur site</option>
                                </select>
                                <x-input-error :messages="$errors->get('type')" class="mt-2" />
                            </div>

                            <!-- Date et Heure -->
                            <div>
                                <x-input-label for="scheduled_at" value="{{ __('Date et Heure') }}" />
                                <x-text-input id="scheduled_at" class="block mt-1 w-full" type="datetime-local" name="scheduled_at" :value="old('scheduled_at', $interview->scheduled_at->format('Y-m-d\TH:i'))" required />
                                <x-input-error :messages="$errors->get('scheduled_at')" class="mt-2" />
                            </div>
                        </div>

                        <!-- Notes de préparation -->
                        <div class="mb-4">
                            <x-input-label for="preparation_notes" value="{{ __('Notes de préparation (optionnel)') }}" />
                            <textarea id="preparation_notes" name="preparation_notes" class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm" rows="4">{{ old('preparation_notes', $interview->preparation_notes) }}</textarea>
                            <x-input-error :messages="$errors->get('preparation_notes')" class="mt-2" />
                        </div>

                        <!-- Résultat -->
                        <div class="mb-4">
                            <x-input-label for="result" value="{{ __('Résultat') }}" />
                            <select id="result" name="result" class="block mt-1 w-full md:w-1/2 border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                                <option value="en attente" @selected(old('result', $interview->result) == 'en attente' || !$interview->result)>En attente</option>
                                <option value="réussi" @selected(old('result', $interview->result) == 'réussi')>Réussi</option>
                                <option value="échoué" @selected(old('result', $interview->result) == 'échoué')>Échoué</option>
                            </select>
                            <x-input-error :messages="$errors->get('result')" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-end mt-4">
                            <a href="{{ route('applications.show', $application) }}" class="text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 underline mr-4">
                                Annuler
                            </a>
                            <x-primary-button>
                                {{ __('Mettre à jour') }}
                            </x-primary-button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
