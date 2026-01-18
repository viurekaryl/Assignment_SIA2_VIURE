<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-bold text-2xl text-orange-900 dark:text-orange-200 leading-tight">
                {{ __('Dashboard') }}
            </h2>
            <div class="text-sm font-medium text-orange-600 bg-orange-100 px-4 py-1 rounded-full">
                Welcome back, {{ Auth::user()->name }}!
            </div>
        </div>
    </x-slot>

    <div class="py-12 bg-orange-50/50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="bg-white/70 backdrop-blur-md overflow-hidden shadow-xl shadow-orange-100/50 border border-orange-100 sm:rounded-3xl">
                <div class="p-8">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="p-3 bg-orange-500 rounded-2xl shadow-lg shadow-orange-200">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-gray-900">System Overview</h3>
                            <p class="text-sm text-gray-500">Everything looks good today.</p>
                        </div>
                    </div>

                    <hr class="border-orange-100 mb-6">

                    <div class="text-gray-700 font-medium">
                        <div class="bg-orange-50 border-l-4 border-orange-500 p-4 rounded-r-xl">
                            <span class="text-orange-800">✨ {{ __("You're logged in!") }}</span>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-8">
                        <div class="p-5 bg-white border border-orange-50 rounded-2xl shadow-sm hover:shadow-md transition">
                            <p class="text-gray-500 text-xs uppercase tracking-widest font-bold">Total Activity</p>
                            <p class="text-2xl font-black text-orange-600">1,284</p>
                        </div>
                        <div class="p-5 bg-white border border-orange-50 rounded-2xl shadow-sm hover:shadow-md transition">
                            <p class="text-gray-500 text-xs uppercase tracking-widest font-bold">Recent Notifications</p>
                            <p class="text-2xl font-black text-orange-600">5 New</p>
                        </div>
                        <div class="p-5 bg-white border border-orange-50 rounded-2xl shadow-sm hover:shadow-md transition">
                            <p class="text-gray-500 text-xs uppercase tracking-widest font-bold">Account Level</p>
                            <p class="text-2xl font-black text-orange-600">Pro</p>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>