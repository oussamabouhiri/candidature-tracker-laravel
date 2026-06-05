<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Détails de l\'Entretien') }}
            </h2>
            <div class="space-x-2">
                <a href="{{ route('applications.show', $application) }}" class="inline-flex items-center px-4 py-2 bg-gray-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-600 transition">
                    Retour à la candidature
                </a>
                <a href="{{ route('applications.interviews.edit', [$application, $interview]) }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 transition">
                    Modifier
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="text-2xl font-bold mb-2">Entretien pour {{ $application->job_title }} chez {{ $application->company_name }}</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 my-6">
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400 uppercase font-semibold">Type</p>
                            <p class="font-medium">{{ ucfirst($interview->type) }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400 uppercase font-semibold">Date et Heure</p>
                            <p class="font-medium">{{ $interview->scheduled_at->format('d/m/Y à H:i') }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400 uppercase font-semibold">Résultat</p>
                            <p class="font-medium">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                    @if($interview->result === 'en attente' || !$interview->result) bg-yellow-100 text-yellow-800 
                                    @elseif($interview->result === 'réussi') bg-green-100 text-green-800 
                                    @elseif($interview->result === 'échoué') bg-red-100 text-red-800 @endif">
                                    {{ ucfirst($interview->result ?? 'En attente') }}
                                </span>
                            </p>
                        </div>
                    </div>

                    @if($interview->preparation_notes)
                        <div class="mt-4 border-t border-gray-200 dark:border-gray-700 pt-4">
                            <p class="text-sm text-gray-500 dark:text-gray-400 uppercase font-semibold mb-2">Notes de préparation</p>
                            <div class="bg-gray-50 dark:bg-gray-900 p-4 rounded-md whitespace-pre-wrap">{{ $interview->preparation_notes }}</div>
                        </div>
                    @endif
                    
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
