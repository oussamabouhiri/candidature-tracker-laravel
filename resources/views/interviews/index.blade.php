<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
                {{ __('Entretiens pour') }} <span class="text-indigo-600">{{ $application->company_name }}</span>
            </h2>
            <a href="{{ route('applications.show', $application) }}" class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-500 transition shadow-sm">
                &larr; Retour à la candidature
            </a>
        </div>
    </x-slot>

    <div class="py-12 bg-slate-50 min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-gray-100">
                <div class="p-6 text-gray-900">
                    <ul class="space-y-4">
                        @foreach($interviews as $interview)
                            <li class="p-5 border border-gray-200 rounded-xl hover:shadow-md transition-shadow flex justify-between items-center">
                                <div>
                                    <p class="font-bold text-gray-900">{{ ucfirst($interview->type) }}</p>
                                    <p class="text-sm text-gray-500 mt-0.5">{{ $interview->scheduled_at->format('d/m/Y à H:i') }}</p>
                                </div>
                                <a href="{{ route('applications.interviews.show', [$application, $interview]) }}" class="px-3 py-1.5 text-sm font-medium text-indigo-600 bg-indigo-50 border border-indigo-100 rounded-md hover:bg-indigo-100 transition">Voir</a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
