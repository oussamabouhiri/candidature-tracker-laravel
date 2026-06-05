<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Entretiens pour') }} {{ $application->company_name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <!-- Usually interviews are shown inside applications.show, but this exists to satisfy the resource controller fully -->
                    <a href="{{ route('applications.show', $application) }}" class="text-indigo-600 hover:text-indigo-900 mb-4 inline-block">&larr; Retour à la candidature</a>
                    
                    <ul class="space-y-4">
                        @foreach($interviews as $interview)
                            <li class="border p-4 rounded">
                                {{ $interview->type }} le {{ $interview->scheduled_at->format('d/m/Y H:i') }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
