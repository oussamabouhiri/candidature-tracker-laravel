<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Modifier Candidature') }} : {{ $application->company_name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    
                    <form method="POST" action="{{ route('applications.update', $application) }}">
                        @csrf
                        @method('PUT')

                        <!-- Entreprise -->
                        <div class="mb-4">
                            <x-input-label for="company_name" value="{{ __('Entreprise') }}" />
                            <x-text-input id="company_name" class="block mt-1 w-full" type="text" name="company_name" :value="old('company_name', $application->company_name)" required autofocus />
                            <x-input-error :messages="$errors->get('company_name')" class="mt-2" />
                        </div>

                        <!-- Poste -->
                        <div class="mb-4">
                            <x-input-label for="job_title" value="{{ __('Titre du poste') }}" />
                            <x-text-input id="job_title" class="block mt-1 w-full" type="text" name="job_title" :value="old('job_title', $application->job_title)" required />
                            <x-input-error :messages="$errors->get('job_title')" class="mt-2" />
                        </div>

                        <!-- URL de l'offre -->
                        <div class="mb-4">
                            <x-input-label for="offer_url" value="{{ __('Lien de l\'offre (optionnel)') }}" />
                            <x-text-input id="offer_url" class="block mt-1 w-full" type="url" name="offer_url" :value="old('offer_url', $application->offer_url)" />
                            <x-input-error :messages="$errors->get('offer_url')" class="mt-2" />
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <!-- Statut -->
                            <div>
                                <x-input-label for="status" value="{{ __('Statut') }}" />
                                <select id="status" name="status" class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                                    <option value="en attente" @selected(old('status', $application->status) == 'en attente')>En attente</option>
                                    <option value="entretien" @selected(old('status', $application->status) == 'entretien')>Entretien</option>
                                    <option value="acceptée" @selected(old('status', $application->status) == 'acceptée')>Acceptée</option>
                                    <option value="refusée" @selected(old('status', $application->status) == 'refusée')>Refusée</option>
                                </select>
                                <x-input-error :messages="$errors->get('status')" class="mt-2" />
                            </div>

                            <!-- Priorité -->
                            <div>
                                <x-input-label for="priority" value="{{ __('Priorité') }}" />
                                <select id="priority" name="priority" class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                                    <option value="basse" @selected(old('priority', $application->priority) == 'basse')>Basse</option>
                                    <option value="moyenne" @selected(old('priority', $application->priority) == 'moyenne')>Moyenne</option>
                                    <option value="haute" @selected(old('priority', $application->priority) == 'haute')>Haute</option>
                                </select>
                                <x-input-error :messages="$errors->get('priority')" class="mt-2" />
                            </div>
                        </div>

                        <!-- Date de candidature -->
                        <div class="mb-4">
                            <x-input-label for="applied_at" value="{{ __('Date de candidature') }}" />
                            <x-text-input id="applied_at" class="block mt-1 w-full" type="date" name="applied_at" :value="old('applied_at', $application->applied_at->format('Y-m-d'))" required />
                            <x-input-error :messages="$errors->get('applied_at')" class="mt-2" />
                        </div>

                        <!-- Notes -->
                        <div class="mb-4">
                            <x-input-label for="notes" value="{{ __('Notes (optionnel)') }}" />
                            <textarea id="notes" name="notes" class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm" rows="4">{{ old('notes', $application->notes) }}</textarea>
                            <x-input-error :messages="$errors->get('notes')" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-end mt-4">
                            <a href="{{ route('applications.index') }}" class="text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 underline mr-4">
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
