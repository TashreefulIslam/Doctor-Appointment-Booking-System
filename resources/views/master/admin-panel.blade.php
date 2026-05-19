<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>

<body class="antialiased text-gray-800 bg-gradient-to-b from-gray-50 to-gray-100">
    @include('sweetalert::alert')

    <div class="min-h-screen flex">
        <!-- Sidebar -->
        <aside id="sidebar" class="fixed inset-y-0 left-0 z-30 w-72 transform -translate-x-full md:translate-x-0 transition-transform bg-gradient-to-b from-white to-gray-50 border-r border-gray-200 shadow-sm">
            <div class="p-6 flex items-center gap-3 border-b border-gray-100">
                <div class="h-10 w-10 bg-indigo-600 rounded flex items-center justify-center text-white font-bold">M</div>
                <div>
                    <div class="text-lg font-semibold text-gray-800">Medinova</div>
                    <div class="text-xs text-gray-500">Administration</div>
                </div>
            </div>

            <nav class="px-4 pb-6 space-y-1">
                <a href="/admin-panel" class="flex items-center gap-3 p-3 rounded-lg text-gray-700 hover:bg-indigo-50 hover:text-indigo-600 transition">
                    <svg class="h-5 w-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M13 5v6h6" />
                    </svg>
                    <span class="font-medium">Dashboard</span>
                </a>

                <a href="/admin-panel/user-list" class="flex items-center gap-3 p-3 rounded-lg text-gray-700 hover:bg-indigo-50 hover:text-indigo-600 transition">
                    <svg class="h-5 w-5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87M12 11a4 4 0 100-8 4 4 0 000 8z" />
                    </svg>
                    <span class="font-medium">User List</span>
                </a>

                <a href="/admin-panel/doctor-list" class="flex items-center gap-3 p-3 rounded-lg text-gray-700 hover:bg-indigo-50 hover:text-indigo-600 transition">
                    <svg class="h-5 w-5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c1.657 0 3-1.567 3-3.5S13.657 1 12 1 9 2.567 9 4.5 10.343 8 12 8zM6 21v-2a4 4 0 014-4h4a4 4 0 014 4v2" />
                    </svg>
                    <span class="font-medium">Doctor List</span>
                </a>

                <a href="/admin-panel/create-doctor" class="flex items-center gap-3 p-3 rounded-lg text-gray-700 hover:bg-indigo-50 hover:text-indigo-600 transition">
                    <svg class="h-5 w-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    <span class="font-medium">Create Doctor</span>
                </a>

                <a href="/admin-panel/appointment-list" class="flex items-center gap-3 p-3 rounded-lg text-gray-700 hover:bg-indigo-50 hover:text-indigo-600 transition">
                    <svg class="h-5 w-5 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3M3 11h18M5 21h14a2 2 0 002-2V8H3v11a2 2 0 002 2z" />
                    </svg>
                    <span class="font-medium">Appointment List</span>
                </a>


                <a href="{{route('logout')}}" class="w-full text-left flex items-center gap-3 p-3 rounded-lg text-red-600 hover:bg-red-50 transition">
                    <svg class="h-5 w-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7" />
                    </svg>
                    <span class="font-medium">Logout</span>
                </a>
            </nav>
        </aside>

        <!-- Content area -->
        <div class="flex-1 min-w-0 md:ml-72">
            <header class="flex items-center justify-between p-4 bg-white/80 backdrop-blur border-b border-gray-200">
                <div class="flex items-center gap-3">
                    <button id="sidebar-toggle-btn" class="md:hidden p-2 rounded-md bg-gray-100">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>

                    <h1 class="text-2xl font-semibold text-gray-900">Dashboard</h1>
                </div>

                <div class="flex items-center gap-4">
                    <div class="relative">
                        <button class="p-2 rounded-lg hover:bg-gray-100">
                            <svg class="h-5 w-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 10-12 0v3.159c0 .538-.214 1.055-.595 1.436L4 17h11z" />
                            </svg>
                        </button>
                        <span class="absolute -top-1 -right-1 text-xs bg-red-500 text-white rounded-full px-1.5">3</span>
                    </div>
                    <div class="text-sm text-gray-600">Welcome, <span class="font-medium">Admin</span></div>
                    <div class="h-9 w-9 bg-gray-200 rounded-full flex items-center justify-center text-sm font-medium text-gray-700">A</div>
                </div>
            </header>
            <main class="p-6 space-y-6">
                @yield('main-content')
            </main>
        </div>
    </div>

    <script>
        const toggleBtn = document.getElementById('sidebar-toggle-btn');
        const sidebar = document.getElementById('sidebar');
        toggleBtn && toggleBtn.addEventListener('click', () => {
            sidebar.classList.toggle('-translate-x-full');
        });
    </script>
</body>

</html>