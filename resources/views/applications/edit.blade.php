<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Modifier la Candidature') }} : {{ $application->company_name }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 dark:bg-gray-900 min-h-screen">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-xl border border-gray-100 dark:border-gray-700">
                <div class="p-8 text-gray-900 dark:text-gray-100">
                    
                    <form method="POST" action="{{ route('applications.update', $application) }}">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <!-- Company Name -->
                            <div>
                                <x-input-label for="company_name" value="{{ __('Entreprise') }}" class="mb-1" />
                                <x-text-input id="company_name" class="block w-full border-gray-300 dark:border-gray-600 focus:border-blue-500 focus:ring-blue-500 rounded-lg shadow-sm" type="text" name="company_name" :value="old('company_name', $application->company_name)" required autofocus />
                                <x-input-error :messages="$errors->get('company_name')" class="mt-2 text-red-600" />
                            </div>

                            <!-- Job Title -->
                            <div>
                                <x-input-label for="job_title" value="{{ __('Intitulé du poste') }}" class="mb-1" />
                                <x-text-input id="job_title" class="block w-full border-gray-300 dark:border-gray-600 focus:border-blue-500 focus:ring-blue-500 rounded-lg shadow-sm" type="text" name="job_title" :value="old('job_title', $application->job_title)" required />
                                <x-input-error :messages="$errors->get('job_title')" class="mt-2 text-red-600" />
                            </div>
                        </div>

                        <!-- Offer URL -->
                        <div class="mb-6">
                            <x-input-label for="offer_url" value="{{ __('Lien de l\'offre (optionnel)') }}" class="mb-1" />
                            <x-text-input id="offer_url" class="block w-full border-gray-300 dark:border-gray-600 focus:border-blue-500 focus:ring-blue-500 rounded-lg shadow-sm" type="url" name="offer_url" :value="old('offer_url', $application->offer_url)" />
                            <x-input-error :messages="$errors->get('offer_url')" class="mt-2 text-red-600" />
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                            <!-- Status -->
                            <div>
                                <x-input-label for="status" value="{{ __('Statut') }}" class="mb-1" />
                                <select id="status" name="status" class="block w-full border-gray-300 dark:border-gray-600 focus:border-blue-500 focus:ring-blue-500 rounded-lg shadow-sm text-sm" required>
                                    <option value="en attente" @selected(old('status', $application->status) == 'en attente')>En attente</option>
                                    <option value="entretien" @selected(old('status', $application->status) == 'entretien')>Entretien</option>
                                    <option value="acceptée" @selected(old('status', $application->status) == 'acceptée')>Acceptée</option>
                                    <option value="refusée" @selected(old('status', $application->status) == 'refusée')>Refusée</option>
                                </select>
                                <x-input-error :messages="$errors->get('status')" class="mt-2 text-red-600" />
                            </div>

                            <!-- Priority -->
                            <div>
                                <x-input-label for="priority" value="{{ __('Priorité') }}" class="mb-1" />
                                <select id="priority" name="priority" class="block w-full border-gray-300 dark:border-gray-600 focus:border-blue-500 focus:ring-blue-500 rounded-lg shadow-sm text-sm" required>
                                    <option value="basse" @selected(old('priority', $application->priority) == 'basse')>Basse</option>
                                    <option value="moyenne" @selected(old('priority', $application->priority) == 'moyenne')>Moyenne</option>
                                    <option value="haute" @selected(old('priority', $application->priority) == 'haute')>Haute</option>
                                </select>
                                <x-input-error :messages="$errors->get('priority')" class="mt-2 text-red-600" />
                            </div>

                            <!-- Applied At -->
                            <div>
                                <x-input-label for="applied_at" value="{{ __('Date de candidature') }}" class="mb-1" />
                                <x-text-input id="applied_at" class="block w-full border-gray-300 dark:border-gray-600 focus:border-blue-500 focus:ring-blue-500 rounded-lg shadow-sm text-sm" type="date" name="applied_at" :value="old('applied_at', $application->applied_at ? $application->applied_at->format('Y-m-d') : '')" />
                                <x-input-error :messages="$errors->get('applied_at')" class="mt-2 text-red-600" />
                            </div>
                        </div>

                        <!-- Notes -->
                        <div class="mb-8">
                            <x-input-label for="notes" value="{{ __('Notes (optionnel)') }}" class="mb-1" />
                            <textarea id="notes" name="notes" class="block w-full border-gray-300 dark:border-gray-600 focus:border-blue-500 focus:ring-blue-500 rounded-lg shadow-sm" rows="4">{{ old('notes', $application->notes) }}</textarea>
                            <x-input-error :messages="$errors->get('notes')" class="mt-2 text-red-600" />
                        </div>

                        <div class="flex items-center justify-end pt-4 border-t border-gray-100 dark:border-gray-700">
                            <a href="{{ route('applications.show', $application) }}" class="text-gray-500 hover:text-gray-800 dark:text-gray-400 dark:hover:text-gray-200 font-medium mr-6 transition">
                                Annuler
                            </a>
                            <button type="submit" class="inline-flex items-center px-6 py-2.5 bg-blue-800 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 transition shadow-sm">
                                Mettre à jour
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
