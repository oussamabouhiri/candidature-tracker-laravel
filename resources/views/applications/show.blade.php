<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Détails de la candidature') }}
            </h2>
            <div class="space-x-2">
                <a href="{{ route('applications.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-600 transition">
                    Retour
                </a>
                <a href="{{ route('applications.edit', $application) }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 transition">
                    Modifier
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            @if (session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="text-2xl font-bold mb-4">{{ $application->job_title }} chez {{ $application->company_name }}</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400 uppercase font-semibold">Statut</p>
                            <p class="font-medium">{{ ucfirst($application->status) }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400 uppercase font-semibold">Priorité</p>
                            <p class="font-medium">{{ ucfirst($application->priority) }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400 uppercase font-semibold">Date de candidature</p>
                            <p class="font-medium">{{ $application->applied_at->format('d/m/Y') }}</p>
                        </div>
                        @if($application->offer_url)
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400 uppercase font-semibold">Lien de l'offre</p>
                            <p class="font-medium">
                                <a href="{{ $application->offer_url }}" target="_blank" class="text-blue-600 hover:underline">Voir l'offre</a>
                            </p>
                        </div>
                        @endif
                    </div>

                    @if($application->notes)
                        <div class="mt-4 border-t border-gray-200 dark:border-gray-700 pt-4">
                            <p class="text-sm text-gray-500 dark:text-gray-400 uppercase font-semibold mb-2">Notes</p>
                            <div class="bg-gray-50 dark:bg-gray-900 p-4 rounded-md whitespace-pre-wrap">{{ $application->notes }}</div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Future: Interviews Section -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-xl font-bold">Entretiens</h3>
                        <!-- We will add create interview button here in a later step -->
                    </div>
                    
                    @forelse ($application->interviews as $interview)
                        <div class="mb-4 p-4 border border-gray-200 dark:border-gray-700 rounded-md">
                            <p class="font-semibold">{{ ucfirst($interview->type) }} - {{ $interview->scheduled_at->format('d/m/Y H:i') }}</p>
                            <p>Résultat: {{ $interview->result ?? 'En attente' }}</p>
                        </div>
                    @empty
                        <p class="text-gray-500 dark:text-gray-400">Aucun entretien programmé pour le moment.</p>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
