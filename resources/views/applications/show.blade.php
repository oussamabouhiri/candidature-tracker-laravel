<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4">
            <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
                {{ __('Détails de la Candidature') }}
            </h2>
            <div class="flex items-center gap-3">
                <a href="{{ route('applications.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-white border border-gray-300 rounded-lg font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-50 transition shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Retour
                </a>
                <a href="{{ route('applications.edit', $application) }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-indigo-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-500 transition shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    Modifier
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-10 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

            @if (session('success'))
                <div class="flex items-center gap-2 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg" role="alert">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            <!-- Application Info Card -->
            <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-gray-100">
                <div class="px-6 py-5 border-b border-gray-100 bg-slate-50/60">
                    <h3 class="text-lg font-bold text-gray-900">Informations sur la candidature</h3>
                </div>
                <div class="p-6 text-gray-900">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                        <!-- Company -->
                        <div>
                            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Entreprise</p>
                            <p class="text-lg font-bold text-gray-900">{{ $application->company_name }}</p>
                        </div>

                        <!-- Job Title -->
                        <div>
                            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Poste</p>
                            <p class="text-lg font-medium text-gray-800">{{ $application->job_title }}</p>
                        </div>

                        <!-- Status -->
                        <div>
                            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Statut</p>
                            <x-status-badge :status="$application->status" />
                        </div>

                        <!-- Priority -->
                        <div>
                            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Priorité</p>
                            <x-priority-badge :priority="$application->priority" />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6 pt-6 border-t border-gray-100">
                        <div>
                            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Lien de l'offre</p>
                            @if($application->offer_url)
                                <a href="{{ $application->offer_url }}" target="_blank" rel="noopener noreferrer" class="text-indigo-600 hover:text-indigo-500 hover:underline inline-flex items-center font-medium">
                                    Voir l'annonce
                                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                                </a>
                            @else
                                <span class="text-gray-400 italic">Non spécifié</span>
                            @endif
                        </div>
                        <div>
                            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Date de candidature</p>
                            <p class="text-gray-800">{{ $application->applied_at ? $application->applied_at->format('d/m/Y') : 'Non spécifiée' }}</p>
                        </div>
                    </div>

                    @if($application->notes)
                        <div class="mt-6 pt-6 border-t border-gray-100">
                            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Notes</p>
                            <div class="bg-amber-50 p-4 rounded-lg border border-amber-100 text-gray-700 whitespace-pre-wrap">{{ $application->notes }}</div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Interviews Section -->
            <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-gray-100">
                <div class="px-6 py-5 border-b border-gray-100 bg-slate-50/60 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                    <h3 class="text-lg font-bold text-gray-900">Entretiens Programmés</h3>
                    <a href="{{ route('applications.interviews.create', $application) }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-indigo-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-500 transition shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                        Programmer un entretien
                    </a>
                </div>
                <div class="p-6 text-gray-900">

                    <div class="space-y-4">
                        @forelse ($application->interviews->sortBy('scheduled_at') as $interview)
                            <div class="p-5 border border-gray-200 rounded-xl bg-white shadow-sm hover:shadow-md hover:border-gray-300 transition duration-200 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                                <div>
                                    <div class="flex items-center gap-3 mb-1.5">
                                        <p class="font-bold text-lg text-gray-900">{{ ucfirst($interview->type) }}</p>
                                        <x-result-badge :result="$interview->result" />
                                    </div>
                                    <div class="flex items-center text-sm text-gray-600">
                                        <svg class="w-4 h-4 mr-1.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                        {{ $interview->scheduled_at->format('d/m/Y à H:i') }}
                                    </div>
                                </div>

                                <div class="flex items-center gap-2 w-full sm:w-auto">
                                    <a href="{{ route('applications.interviews.show', [$application, $interview]) }}" class="flex-1 sm:flex-none text-center px-3 py-1.5 text-xs font-semibold text-gray-700 bg-gray-100 rounded-md hover:bg-gray-200 transition">Voir</a>
                                    <a href="{{ route('applications.interviews.edit', [$application, $interview]) }}" class="flex-1 sm:flex-none text-center px-3 py-1.5 text-xs font-semibold text-indigo-700 bg-indigo-50 rounded-md hover:bg-indigo-100 transition">Modifier</a>

                                    <form action="{{ route('applications.interviews.destroy', [$application, $interview]) }}" method="POST" class="flex-1 sm:flex-none m-0" onsubmit="return confirm('Voulez-vous vraiment supprimer cet entretien ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="w-full px-3 py-1.5 text-xs font-semibold text-red-700 bg-red-50 rounded-md hover:bg-red-100 transition">Supprimer</button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-10 bg-slate-50 rounded-xl border border-dashed border-gray-300">
                                <svg class="mx-auto h-12 w-12 text-gray-400 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                <p class="text-gray-700 font-medium mb-1">Aucun entretien programmé pour le moment.</p>
                                <p class="text-sm text-gray-500">Planifiez votre premier entretien avec le bouton ci-dessus.</p>
                            </div>
                        @endforelse
                    </div>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>
