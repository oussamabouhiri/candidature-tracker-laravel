<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Tableau de Bord') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 dark:bg-gray-900 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="mb-8 flex flex-col md:flex-row md:justify-between md:items-center gap-4">
                <div>
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white">Aperçu de vos candidatures</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Suivez l'évolution de vos recherches d'emploi.</p>
                </div>
                <a href="{{ route('applications.index') }}" class="inline-flex items-center justify-center px-6 py-2.5 bg-blue-800 border border-transparent rounded-lg font-semibold text-sm text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150 shadow-sm">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                    Voir mes candidatures
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6">
                <!-- Total -->
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden transition-transform hover:scale-105 duration-200">
                    <div class="p-6">
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Total</p>
                            <div class="p-2 bg-gray-100 dark:bg-gray-700 rounded-lg">
                                <svg class="w-6 h-6 text-gray-600 dark:text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            </div>
                        </div>
                        <div class="mt-4">
                            <h4 class="text-4xl font-extrabold text-gray-900 dark:text-white">{{ $total }}</h4>
                        </div>
                    </div>
                </div>

                <!-- En attente -->
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border-l-4 border-yellow-400 dark:border-yellow-500 overflow-hidden transition-transform hover:scale-105 duration-200">
                    <div class="p-6">
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">En Attente</p>
                            <div class="p-2 bg-yellow-50 dark:bg-yellow-900/30 rounded-lg">
                                <svg class="w-6 h-6 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                        </div>
                        <div class="mt-4">
                            <h4 class="text-4xl font-extrabold text-gray-900 dark:text-white">{{ $pending }}</h4>
                        </div>
                    </div>
                </div>

                <!-- Entretien -->
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border-l-4 border-blue-500 dark:border-blue-500 overflow-hidden transition-transform hover:scale-105 duration-200">
                    <div class="p-6">
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Entretiens</p>
                            <div class="p-2 bg-blue-50 dark:bg-blue-900/30 rounded-lg">
                                <svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z"></path></svg>
                            </div>
                        </div>
                        <div class="mt-4">
                            <h4 class="text-4xl font-extrabold text-gray-900 dark:text-white">{{ $interview }}</h4>
                        </div>
                    </div>
                </div>

                <!-- Acceptée -->
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border-l-4 border-green-500 dark:border-green-500 overflow-hidden transition-transform hover:scale-105 duration-200">
                    <div class="p-6">
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Acceptées</p>
                            <div class="p-2 bg-green-50 dark:bg-green-900/30 rounded-lg">
                                <svg class="w-6 h-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                        </div>
                        <div class="mt-4">
                            <h4 class="text-4xl font-extrabold text-gray-900 dark:text-white">{{ $accepted }}</h4>
                        </div>
                    </div>
                </div>

                <!-- Refusée -->
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border-l-4 border-red-500 dark:border-red-500 overflow-hidden transition-transform hover:scale-105 duration-200">
                    <div class="p-6">
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Refusées</p>
                            <div class="p-2 bg-red-50 dark:bg-red-900/30 rounded-lg">
                                <svg class="w-6 h-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                        </div>
                        <div class="mt-4">
                            <h4 class="text-4xl font-extrabold text-gray-900 dark:text-white">{{ $rejected }}</h4>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
