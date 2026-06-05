<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Tableau de Bord') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="mb-6 flex justify-between items-center">
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">Statistiques de vos candidatures</h3>
                <a href="{{ route('applications.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 dark:bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-white dark:text-gray-800 uppercase tracking-widest hover:bg-gray-700 dark:hover:bg-white focus:bg-gray-700 dark:focus:bg-white active:bg-gray-900 dark:active:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                    Voir mes candidatures
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6">
                <!-- Total -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-center">
                        <div class="text-sm text-gray-500 dark:text-gray-400 uppercase tracking-wide font-semibold">Total</div>
                        <div class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">{{ $total }}</div>
                    </div>
                </div>

                <!-- En attente -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg border-b-4 border-yellow-500">
                    <div class="p-6 text-center">
                        <div class="text-sm text-gray-500 dark:text-gray-400 uppercase tracking-wide font-semibold">En Attente</div>
                        <div class="mt-2 text-3xl font-bold text-yellow-600 dark:text-yellow-400">{{ $pending }}</div>
                    </div>
                </div>

                <!-- Entretien -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg border-b-4 border-blue-500">
                    <div class="p-6 text-center">
                        <div class="text-sm text-gray-500 dark:text-gray-400 uppercase tracking-wide font-semibold">Entretiens</div>
                        <div class="mt-2 text-3xl font-bold text-blue-600 dark:text-blue-400">{{ $interview }}</div>
                    </div>
                </div>

                <!-- Acceptée -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg border-b-4 border-green-500">
                    <div class="p-6 text-center">
                        <div class="text-sm text-gray-500 dark:text-gray-400 uppercase tracking-wide font-semibold">Acceptées</div>
                        <div class="mt-2 text-3xl font-bold text-green-600 dark:text-green-400">{{ $accepted }}</div>
                    </div>
                </div>

                <!-- Refusée -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg border-b-4 border-red-500">
                    <div class="p-6 text-center">
                        <div class="text-sm text-gray-500 dark:text-gray-400 uppercase tracking-wide font-semibold">Refusées</div>
                        <div class="mt-2 text-3xl font-bold text-red-600 dark:text-red-400">{{ $rejected }}</div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
