<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
                {{ __('Détails de l\'Entretien') }}
            </h2>
            <div class="space-x-3">
                <a href="{{ route('applications.show', $application) }}" class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-500 transition shadow-sm">
                    Retour à la candidature
                </a>
                <a href="{{ route('applications.interviews.edit', [$application, $interview]) }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-500 transition shadow-sm">
                    Modifier
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12 bg-slate-50 min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-gray-100">
                <div class="px-6 py-5 border-b border-gray-100 bg-gray-50/50">
                    <h3 class="text-xl font-bold text-gray-900">Entretien pour <span class="text-indigo-600">{{ $application->job_title }}</span> chez <span class="text-indigo-600">{{ $application->company_name }}</span></h3>
                </div>
                <div class="p-6 text-gray-900">

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                        <div>
                            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Type</p>
                            <p class="text-lg font-bold text-gray-900">{{ ucfirst($interview->type) }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Date et Heure</p>
                            <p class="text-lg font-medium text-gray-800">{{ $interview->scheduled_at->format('d/m/Y à H:i') }}</p>
                        </div>
                        <div>
                            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Résultat</p>
                            @php
                                $resultClass = match($interview->result ?? 'en attente') {
                                    'réussi' => 'bg-green-100 text-green-800 border-green-200',
                                    'échoué' => 'bg-red-100 text-red-800 border-red-200',
                                    default  => 'bg-yellow-100 text-yellow-800 border-yellow-200',
                                };
                            @endphp
                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full border {{ $resultClass }}">
                                {{ ucfirst($interview->result ?? 'En attente') }}
                            </span>
                        </div>
                    </div>

                    @if($interview->preparation_notes)
                        <div class="mt-6 pt-6 border-t border-gray-100">
                            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Notes de préparation</p>
                            <div class="bg-indigo-50/50 p-4 rounded-lg border border-indigo-100 text-gray-700 whitespace-pre-wrap">{{ $interview->preparation_notes }}</div>
                        </div>
                    @endif

                </div>
            </div>

        </div>
    </div>
</x-app-layout>
