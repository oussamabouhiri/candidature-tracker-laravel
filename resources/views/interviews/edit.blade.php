<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
                {{ __('Modifier Entretien') }} : <span class="text-indigo-600">{{ $application->company_name }}</span>
            </h2>
            <a href="{{ route('applications.show', $application) }}" class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-500 transition shadow-sm">
                Retour à la candidature
            </a>
        </div>
    </x-slot>

    <div class="py-12 bg-slate-50 min-h-screen">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-gray-100">
                <div class="p-8 text-gray-900">

                    <form method="POST" action="{{ route('applications.interviews.update', [$application, $interview]) }}">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <!-- Type d'entretien -->
                            <div>
                                <x-input-label for="type" value="{{ __('Type d\'entretien') }}" class="mb-1" />
                                <select id="type" name="type" class="block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-lg shadow-sm text-sm" required>
                                    <option value="téléphone" @selected(old('type', $interview->type) == 'téléphone')>Téléphone</option>
                                    <option value="technique" @selected(old('type', $interview->type) == 'technique')>Technique</option>
                                    <option value="RH" @selected(old('type', $interview->type) == 'RH')>Ressources Humaines</option>
                                    <option value="sur site" @selected(old('type', $interview->type) == 'sur site')>Sur site</option>
                                </select>
                                <x-input-error :messages="$errors->get('type')" class="mt-2 text-red-600" />
                            </div>

                            <!-- Date et Heure -->
                            <div>
                                <x-input-label for="scheduled_at" value="{{ __('Date et Heure') }}" class="mb-1" />
                                <x-text-input id="scheduled_at" class="block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-lg shadow-sm" type="datetime-local" name="scheduled_at" :value="old('scheduled_at', $interview->scheduled_at->format('Y-m-d\TH:i'))" required />
                                <x-input-error :messages="$errors->get('scheduled_at')" class="mt-2 text-red-600" />
                            </div>
                        </div>

                        <!-- Résultat -->
                        <div class="mb-6">
                            <x-input-label for="result" value="{{ __('Résultat') }}" class="mb-1" />
                            <select id="result" name="result" class="block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-lg shadow-sm text-sm">
                                <option value="en attente" @selected(old('result', $interview->result) == 'en attente' || !$interview->result)>En attente</option>
                                <option value="réussi" @selected(old('result', $interview->result) == 'réussi')>Réussi</option>
                                <option value="échoué" @selected(old('result', $interview->result) == 'échoué')>Échoué</option>
                            </select>
                            <x-input-error :messages="$errors->get('result')" class="mt-2 text-red-600" />
                        </div>

                        <!-- Notes de préparation -->
                        <div class="mb-8">
                            <x-input-label for="preparation_notes" value="{{ __('Notes de préparation (optionnel)') }}" class="mb-1" />
                            <textarea id="preparation_notes" name="preparation_notes" class="block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-lg shadow-sm" rows="5">{{ old('preparation_notes', $interview->preparation_notes) }}</textarea>
                            <x-input-error :messages="$errors->get('preparation_notes')" class="mt-2 text-red-600" />
                        </div>

                        <div class="flex items-center justify-end pt-4 border-t border-gray-100">
                            <a href="{{ route('applications.show', $application) }}" class="text-gray-500 hover:text-gray-800 font-medium mr-6 transition">
                                Annuler
                            </a>
                            <button type="submit" class="inline-flex items-center px-6 py-2.5 bg-indigo-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-500 transition shadow-sm">
                                Mettre à jour
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
