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

            <!-- Interviews Section -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="flex justify-between items-center mb-6 border-b border-gray-200 dark:border-gray-700 pb-4">
                        <h3 class="text-xl font-bold">Entretiens</h3>
                        <a href="{{ route('applications.interviews.create', $application) }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 transition">
                            + Programmer un entretien
                        </a>
                    </div>
                    
                    @forelse ($application->interviews->sortBy('scheduled_at') as $interview)
                        <div class="mb-4 p-4 border border-gray-200 dark:border-gray-700 rounded-md bg-gray-50 dark:bg-gray-900 flex justify-between items-center">
                            <div>
                                <p class="font-semibold text-lg">{{ ucfirst($interview->type) }}</p>
                                <p class="text-sm text-gray-600 dark:text-gray-400">Le {{ $interview->scheduled_at->format('d/m/Y à H:i') }}</p>
                                <p class="mt-1">
                                    Résultat: 
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                        @if($interview->result === 'en attente' || !$interview->result) bg-yellow-100 text-yellow-800 
                                        @elseif($interview->result === 'réussi') bg-green-100 text-green-800 
                                        @elseif($interview->result === 'échoué') bg-red-100 text-red-800 @endif">
                                        {{ ucfirst($interview->result ?? 'En attente') }}
                                    </span>
                                </p>
                            </div>
                            
                            <div class="flex space-x-3">
                                <a href="{{ route('applications.interviews.show', [$application, $interview]) }}" class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-300">Voir</a>
                                <a href="{{ route('applications.interviews.edit', [$application, $interview]) }}" class="text-blue-600 hover:text-blue-900 dark:text-blue-400 dark:hover:text-blue-300">Modifier</a>
                                
                                <form action="{{ route('applications.interviews.destroy', [$application, $interview]) }}" method="POST" class="inline" onsubmit="return confirm('Voulez-vous vraiment supprimer cet entretien ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-300">Supprimer</button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-4">
                            <p class="text-gray-500 dark:text-gray-400 mb-2">Aucun entretien programmé pour le moment.</p>
                        </div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
