<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-8xl min-h-[90vh] mx-auto sm:px-6 lg:px-8">
            <div class="flex gap-6">
                <!-- Sidebar Navigation -->
                <div class="w-64 mr-72">
                    <div class="bg-white  shadow-sm sm:rounded-lg sticky top-6">
                        <nav class="p-4">
                            <button onclick="showTab('dashboard')" id="tab-dashboard" class="tab-button active w-full flex items-center px-4 py-3 mb-2 rounded-lg text-left transition">
                                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                                </svg>
                                <span class="font-medium">Dashboard</span>
                            </button>
                            
                            <button onclick="showTab('about')" id="tab-about" class="tab-button w-full flex items-center px-4 py-3 mb-2 rounded-lg text-left transition">
                                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span class="font-medium">About</span>
                            </button>
                            
                            <button onclick="showTab('services')" id="tab-services" class="tab-button w-full flex items-center px-4 py-3 mb-2 rounded-lg text-left transition">
                                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                                <span class="font-medium">Services</span>
                            </button>
                            
                            <button onclick="showTab('contact')" id="tab-contact" class="tab-button w-full flex items-center px-4 py-3 mb-2 rounded-lg text-left transition">
                                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                                <span class="font-medium">Contact</span>
                            </button>
                            
                            <button onclick="showTab('settings')" id="tab-settings" class="tab-button w-full flex items-center px-4 py-3 mb-2 rounded-lg text-left transition">
                                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                <span class="font-medium">Settings</span>
                            </button>
                        </nav>
                    </div>
                </div>

                <!-- Main Content Area -->
                <div class="flex-1">
                    <!-- Dashboard Content -->
                    <div id="content-dashboard" class="tab-content">
                        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                            <div class="p-6 text-gray-900">
                                <h3 class="text-2xl font-bold mb-4">Welcome to Your Dashboard</h3>
                                <p class="text-gray-600 mb-6">{{ __("You're logged in!") }}</p>
                            </div>
                        </div>

                        <!-- Stats Cards -->
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                            <!-- ... your stats cards remain unchanged ... -->
                            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                                <div class="p-6">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 bg-indigo-500 rounded-md p-3">
                                            <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                                            </svg>
                                        </div>
                                        <div class="ml-4">
                                            <h4 class="text-sm font-medium text-gray-500">Total Users</h4>
                                            <p class="text-2xl font-semibold text-gray-900">1,234</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- remaining 3 cards ... -->
                        </div>

                    </div>

                    <div id="content-about" class="tab-content hidden">
                        <!-- About content remains unchanged -->
                         <div>About</div>
                    </div>

                    <div id="content-services" class="tab-content hidden">
                        <!-- Services content remains unchanged -->
                         <div>Services</div>
                    </div>

                    <div id="content-contact" class="tab-content hidden">
                        <!-- Contact content remains unchanged -->
                         <div>Contact</div>
                    </div>

                    <!-- Settings tab content (empty for now - you can add later) -->
                    <div id="content-settings" class="tab-content hidden">
                        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                            <div class="p-6">
                                <h3 class="text-2xl font-bold mb-4">Settings</h3>
                                <p class="text-gray-600">Settings page coming soon...</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript for tab switching -->
    <script>
        function showTab(tabId) {
            // Hide all tab contents
            document.querySelectorAll('.tab-content').forEach(tab => {
                tab.classList.add('hidden');
            });

            // Remove active class from all buttons
            document.querySelectorAll('.tab-button').forEach(btn => {
                btn.classList.remove('active');
            });

            // Show selected tab content
            const content = document.getElementById(`content-${tabId}`);
            if (content) {
                content.classList.remove('hidden');
            }

            // Add active class to clicked button
            const button = document.getElementById(`tab-${tabId}`);
            if (button) {
                button.classList.add('active');
            }
        }

        // Optional: Show dashboard by default when page loads
        document.addEventListener('DOMContentLoaded', () => {
            showTab('dashboard');
        });
    </script>

    <!-- Optional: Add some basic active tab styling -->
    <style>
        .tab-button {
            background-color: transparent;
            color: #4b5563;
        }
        .tab-button:hover {
            background-color: #f3f4f6;
        }
        .tab-button.active {
            background-color: #eef2ff;
            color: #4f46e5;
            font-weight: 600;
        }
        .tab-button.active svg {
            color: #4f46e5;
        }
    </style>
</x-app-layout>