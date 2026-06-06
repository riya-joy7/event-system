<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">

                <div class="p-6 text-gray-900 text-center">
                    
                    {{ __("You're logged in") }}

                    @if(auth()->user()->role === 'admin')

                        <h3 class="text-xl font-bold mb-6">Admin Panel</h3>

                        <div class="flex justify-center gap-6">

                            <!-- Create Event -->
                            <a href="/events/create"
                               class="bg-blue-900 text-white px-6 py-3 rounded-lg shadow hover:bg-blue-800 transition">
                                Create Event
                            </a>

                            <!-- View Events -->
                            <a href="/events"
                               class="bg-blue-900 text-white px-6 py-3 rounded-lg shadow hover:bg-blue-800 transition">
                                View Events
                            </a>

                        </div>

                    @else

                        <h3 class="text-xl font-bold mb-6">User Panel</h3>

                        <div class="flex justify-center">

                            <a href="/events"
                               class="bg-blue-900 text-white px-6 py-3 rounded-lg shadow hover:bg-blue-800 transition">
                                View Events
                            </a>

                        </div>

                    @endif

                </div>

            </div>
        </div>
    </div>
</x-app-layout>