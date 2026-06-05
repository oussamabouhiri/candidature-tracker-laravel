<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Détails de la Candidature') }}
            </h2>
            <div class="space-x-3">
                <a href="{{ route('applications.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-500 transition shadow-sm">
                    Retour
                </a>
                <a href="{{ route('applications.edit', $application) }}" class="inline-flex items-center px-4 py-2 bg-blue-800 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 transition shadow-sm">
                    Modifier la candidature
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-50 dark:bg-gray-900 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            
            @if (session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg relative" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            <!-- Application Info Card -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-xl border border-gray-100 dark:border-gray-700">
                <div class="px-6 py-5 border-b border-gray-100 dark:border-gray-700 bg-gray-50/50 dark:bg-gray-800/50">
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white">Informations sur la candidature</h3>
                </div>
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                        <!-- Company -->
                        <div>
                            <p class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1">Entreprise</p>
                            <p class="text-lg font-bold text-gray-900 dark:text-white">{{ $application->company_name }}</p>
                        </div>
                        
                        <!-- Job Title -->
                        <div>
                            <p class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1">Poste</p>
                            <p class="text-lg font-medium text-gray-800 dark:text-gray-200">{{ $application->job_title }}</p>
                        </div>
                        
                        <!-- Status -->
                        <div>
                            <p class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1">Statut</p>
                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full border
                                @if($application->status === 'en attente') bg-yellow-100 text-yellow-800 border-yellow-200 dark:bg-yellow-900/30 dark:text-yellow-400 dark:border-yellow-800
                                @elseif($application->status === 'entretien') bg-blue-100 text-blue-800 border-blue-200 dark:bg-blue-900/30 dark:text-blue-400 dark:border-blue-800
                                @elseif($application->status === 'acceptée') bg-green-100 text-green-800 border-green-200 dark:bg-green-900/30 dark:text-green-400 dark:border-green-800
                                @elseif($application->status === 'refusée') bg-red-100 text-red-800 border-red-200 dark:bg-red-900/30 dark:text-red-400 dark:border-red-800
                                @endif">
                                {{ ucfirst($application->status) }}
                            </span>
                        </div>
                        
                        <!-- Priority -->
                        <div>
                            <p class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1">Priorité</p>
                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full border
                                @if($application->priority === 'basse') bg-gray-100 text-gray-800 border-gray-200 dark:bg-gray-700 dark:text-gray-300 dark:border-gray-600
                                @elseif($application->priority === 'moyenne') bg-orange-100 text-orange-800 border-orange-200 dark:bg-orange-900/30 dark:text-orange-400 dark:border-orange-800
                                @elseif($application->priority === 'haute') bg-red-100 text-red-800 border-red-200 dark:bg-red-900/30 dark:text-red-400 dark:border-red-800
                                @endif">
                                {{ ucfirst($application->priority) }}
                            </span>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6 pt-6 border-t border-gray-100 dark:border-gray-700">
                        <div>
                            <p class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1">Lien de l'offre</p>
                            @if($application->offer_url)
                                <a href="{{ $application->offer_url }}" target="_blank" class="text-blue-600 dark:text-blue-400 hover:underline inline-flex items-center">
                                    Voir l'annonce
                                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                                </a>
                            @else
                                <span class="text-gray-400 italic">Non spécifié</span>
                            @endif
                        </div>
                        <div>
                            <p class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1">Date de candidature</p>
                            <p class="text-gray-800 dark:text-gray-200">{{ $application->applied_at ? $application->applied_at->format('d/m/Y') : 'Non spécifiée' }}</p>
                        </div>
                    </div>

                    @if($application->notes)
                        <div class="mt-6 pt-6 border-t border-gray-100 dark:border-gray-700">
                            <p class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-2">Notes</p>
                            <div class="bg-yellow-50/50 dark:bg-yellow-900/10 p-4 rounded-lg border border-yellow-100 dark:border-yellow-900/30 text-gray-700 dark:text-gray-300 whitespace-pre-wrap">{{ $application->notes }}</div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Interviews Section -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-xl border border-gray-100 dark:border-gray-700">
                <div class="px-6 py-5 border-b border-gray-100 dark:border-gray-700 bg-gray-50/50 dark:bg-gray-800/50 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white">Entretiens Programmés</h3>
                    <a href="{{ route('applications.interviews.create', $application) }}" class="inline-flex items-center px-4 py-2 bg-blue-800 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 transition shadow-sm">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                        Programmer un entretien
                    </a>
                </div>
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    
                    <div class="space-y-4">
                        @forelse ($application->interviews->sortBy('scheduled_at') as $interview)
                            <div class="p-5 border border-gray-200 dark:border-gray-700 rounded-xl bg-white dark:bg-gray-800 shadow-sm hover:shadow-md transition-shadow duration-200 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                                <div>
                                    <div class="flex items-center space-x-3 mb-1">
                                        <p class="font-bold text-lg text-gray-900 dark:text-white">{{ ucfirst($interview->type) }}</p>
                                        <!-- Result Badge -->
                                        <span class="px-2.5 py-0.5 inline-flex text-xs leading-5 font-semibold rounded-full border
                                            @if($interview->result === 'en attente' || !$interview->result) bg-yellow-100 text-yellow-800 border-yellow-200
                                            @elseif($interview->result === 'réussi') bg-green-100 text-green-800 border-green-200
                                            @elseif($interview->result === 'échoué') bg-red-100 text-red-800 border-red-200 @endif">
                                            {{ ucfirst($interview->result ?? 'En attente') }}
                                        </span>
                                    </div>
                                    <div class="flex items-center text-sm text-gray-600 dark:text-gray-400">
                                        <svg class="w-4 h-4 mr-1.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                        {{ $interview->scheduled_at->format('d/m/Y à H:i') }}
                                    </div>
                                </div>
                                
                                <div class="flex items-center space-x-2 w-full sm:w-auto">
                                    <a href="{{ route('applications.interviews.show', [$application, $interview]) }}" class="flex-1 sm:flex-none text-center px-3 py-1.5 text-sm font-medium text-blue-600 bg-blue-50 border border-blue-100 rounded-md hover:bg-blue-100 transition">Voir</a>
                                    <a href="{{ route('applications.interviews.edit', [$application, $interview]) }}" class="flex-1 sm:flex-none text-center px-3 py-1.5 text-sm font-medium text-indigo-600 bg-indigo-50 border border-indigo-100 rounded-md hover:bg-indigo-100 transition">Modifier</a>
                                    
                                    <form action="{{ route('applications.interviews.destroy', [$application, $interview]) }}" method="POST" class="flex-1 sm:flex-none m-0" onsubmit="return confirm('Voulez-vous vraiment supprimer cet entretien ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="w-full px-3 py-1.5 text-sm font-medium text-red-600 bg-red-50 border border-red-100 rounded-md hover:bg-red-100 transition">Supprimer</button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-8 bg-gray-50 dark:bg-gray-800/50 rounded-xl border border-dashed border-gray-300 dark:border-gray-700">
                                <svg class="mx-auto h-12 w-12 text-gray-400 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                <p class="text-gray-500 dark:text-gray-400 mb-1">Aucun entretien programmé pour le moment.</p>
                            </div>
                        @endforelse
                    </div>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>
