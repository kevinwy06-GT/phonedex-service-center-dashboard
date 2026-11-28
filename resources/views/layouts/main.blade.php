<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Smartphone Dashboard')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    
    <script>
        tailwind.config = {
            darkMode: 'class',
        }
    </script>
    
    <script>
        if (localStorage.getItem('color-theme') === 'dark' || (!('color-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark')
        }
    </script>
    
    <link href="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/flowbite.min.css" rel="stylesheet" />
</head>
<body class="bg-gray-50 dark:bg-gray-900 transition-colors duration-200">

    <button data-drawer-target="default-sidebar" data-drawer-toggle="default-sidebar" aria-controls="default-sidebar" type="button" class="inline-flex items-center p-2 mt-2 ms-3 text-sm text-gray-500 rounded-lg sm:hidden hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-200 dark:text-gray-400 dark:hover:bg-gray-700 dark:focus:ring-gray-600">
        <span class="sr-only">Open sidebar</span>
        <svg class="w-6 h-6" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path clip-rule="evenodd" fill-rule="evenodd" d="M2 4.75A.75.75 0 012.75 4h14.5a.75.75 0 010 1.5H2.75A.75.75 0 012 4.75zm0 10.5a.75.75 0 01.75-.75h7.5a.75.75 0 010 1.5h-7.5a.75.75 0 01-.75-.75zM2 10a.75.75 0 01.75-.75h14.5a.75.75 0 010 1.5H2.75A.75.75 0 012 10z"></path></svg>
    </button>

    <aside id="default-sidebar" class="fixed top-0 left-0 z-40 w-64 h-screen transition-transform -translate-x-full sm:translate-x-0" aria-label="Sidebar">
        <div class="h-full px-3 py-4 overflow-y-auto bg-white dark:bg-gray-800 border-r border-gray-200 dark:border-gray-700 shadow-sm flex flex-col transition-colors duration-200">
            
            <div class="mb-6 px-2">
                <h1 class="text-2xl font-black text-blue-700 dark:text-blue-500">Phone<span class="text-gray-800 dark:text-white">Dex.</span></h1>
            </div>
            
            <ul class="space-y-2 font-medium flex-grow">
                
                {{-- MENU KHUSUS ADMIN: Dashboard Analytics --}}
                @if(auth()->user()->role === 'admin')
                <li>
                    <a href="{{ route('dashboard') }}" class="flex items-center p-2 rounded-lg group transition-colors {{ request()->routeIs('dashboard') ? 'bg-blue-50 text-blue-700 dark:bg-gray-700 dark:text-white' : 'text-gray-900 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                        <svg class="w-5 h-5 transition duration-75 {{ request()->routeIs('dashboard') ? 'text-blue-700 dark:text-blue-500' : 'text-gray-500 dark:text-gray-400 group-hover:text-blue-600 dark:group-hover:text-white' }}" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24"><path d="M13 2v10h10V8a6 6 0 0 0-6-6h-4ZM2 13v3a6 6 0 0 0 6 6h6v-9H2Zm0-2h9V2a6 6 0 0 0-6 6v3Z"/></svg>
                        <span class="ms-3">Dashboard Analytics</span>
                    </a>
                </li>
                @endif

                {{-- MENU UMUM: Catalog Smartphone --}}
                <li>
                    <a href="{{ route('catalog') }}" class="flex items-center p-2 rounded-lg group transition-colors {{ request()->routeIs('catalog') ? 'bg-blue-50 text-blue-700 dark:bg-gray-700 dark:text-white' : 'text-gray-900 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                        <svg class="w-5 h-5 transition duration-75 {{ request()->routeIs('catalog') ? 'text-blue-700 dark:text-blue-500' : 'text-gray-500 dark:text-gray-400 group-hover:text-blue-600 dark:group-hover:text-white' }}" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 22 21"><path d="M16.975 11H10V4.025a1 1 0 0 0-1.066-.998 8.5 8.5 0 1 0 9.039 9.039.999.999 0 0 0-1-1.066h.002Z"/><path d="M12.5 0c-.157 0-.311.01-.465.03A1 1 0 0 0 11 1.07V10h8.93a1 1 0 0 0 1.07-1.035A8.505 8.505 0 0 0 12.5 0Z"/></svg>
                        <span class="ms-3">Catalog Smartphone</span>
                    </a>
                </li>

                {{-- MENU KHUSUS ADMIN: Kelola Smartphone --}}
                @if(auth()->user()->role === 'admin')
                <li>
                    <a href="{{ route('smartphone.create') }}" class="flex items-center p-2 rounded-lg group transition-colors {{ request()->routeIs('smartphone.create') ? 'bg-blue-50 text-blue-700 dark:bg-gray-700 dark:text-white' : 'text-gray-900 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                        <svg class="flex-shrink-0 w-5 h-5 transition duration-75 {{ request()->routeIs('smartphone.create') ? 'text-blue-700 dark:text-blue-500' : 'text-gray-500 dark:text-gray-400 group-hover:text-blue-600 dark:group-hover:text-white' }}" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" /></svg>
                        <span class="flex-1 ms-3 whitespace-nowrap">Add New Smartphone</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('smartphone.deletePage') }}" class="flex items-center p-2 rounded-lg group transition-colors {{ request()->routeIs('smartphone.deletePage') ? 'bg-red-50 text-red-700 dark:bg-red-900 dark:text-red-300' : 'text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-gray-700' }}">
                        <svg class="flex-shrink-0 w-5 h-5 transition duration-75 {{ request()->routeIs('smartphone.deletePage') ? 'text-red-700 dark:text-red-300' : 'text-red-500 group-hover:text-red-700 dark:group-hover:text-red-300' }}" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                        <span class="flex-1 ms-3 whitespace-nowrap font-medium">Delete Smartphone</span>
                    </a>
                </li>
                @endif

                {{-- MENU KHUSUS ADMIN: User Management --}}
                @if(auth()->user()->role === 'admin')
                <li>
                    <a href="{{ route('admin.users.index') }}" class="flex items-center p-2 rounded-lg group transition-colors {{ request()->routeIs('admin.users.*') ? 'bg-purple-50 text-purple-700 dark:bg-gray-700 dark:text-purple-400' : 'text-gray-900 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                        <svg class="flex-shrink-0 w-5 h-5 transition duration-75 {{ request()->routeIs('admin.users.*') ? 'text-purple-700 dark:text-purple-400' : 'text-gray-500 dark:text-gray-400 group-hover:text-purple-600 dark:group-hover:text-purple-400' }}" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                        <span class="flex-1 ms-3 whitespace-nowrap font-medium">User Management</span>
                    </a>
                </li>
                @endif

                {{-- MENU ADMIN & STAFF: Proses Servis --}}
                @if(in_array(auth()->user()->role, ['admin', 'staff']))
                <li>
                    <a href="{{ route('devices.index') }}" class="flex items-center p-2 rounded-lg group transition-colors {{ request()->routeIs('devices.*') ? 'bg-blue-50 text-blue-700 dark:bg-gray-700 dark:text-blue-400' : 'text-gray-900 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                        <svg class="flex-shrink-0 w-5 h-5 transition duration-75 {{ request()->routeIs('devices.*') ? 'text-blue-700 dark:text-blue-400' : 'text-gray-500 dark:text-gray-400 group-hover:text-blue-600 dark:group-hover:text-blue-400' }}" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z" />
                        </svg>
                        <span class="flex-1 ms-3 whitespace-nowrap font-medium">Registrasi HP</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('transactions.index') }}" class="flex items-center p-2 rounded-lg group transition-colors {{ request()->routeIs('transactions.*') ? 'bg-blue-50 text-blue-700 dark:bg-gray-700 dark:text-blue-400' : 'text-gray-900 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                        <svg class="w-5 h-5 transition duration-75 {{ request()->routeIs('transactions.*') ? 'text-blue-700 dark:text-blue-400' : 'text-gray-500 dark:text-gray-400 group-hover:text-blue-600 dark:group-hover:text-blue-400' }}" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                        </svg>
                        <span class="ml-3">Daftar Tiket Servis</span>
                    </a>
                </li>
                @endif

                {{-- HANYA MUNCUL JIKA USER ADALAH CUSTOMER --}}
@if(auth()->user()->role === 'customer')
    <li>
        <a href="{{ route('my-devices.index') }}" class="flex items-center p-2 rounded-lg group transition-colors {{ request()->routeIs('my-devices.*') ? 'bg-blue-50 text-blue-700 dark:bg-gray-700 dark:text-white' : 'text-gray-900 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
            <svg class="w-5 h-5 transition duration-75 {{ request()->routeIs('my-devices.*') ? 'text-blue-700 dark:text-blue-500' : 'text-gray-500 dark:text-gray-400 group-hover:text-blue-600 dark:group-hover:text-white' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
            <span class="ms-3">Perangkat Saya</span>
        </a>
    </li>
@endif
            </ul>

            <ul class="space-y-2 font-medium border-t border-gray-200 dark:border-gray-700 pt-4 mt-4">
                <li>
                    <button id="theme-toggle" type="button" class="flex items-center w-full p-2 text-gray-900 dark:text-gray-300 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 group transition-colors">
                        <svg id="theme-toggle-dark-icon" class="hidden w-5 h-5 text-gray-500 dark:text-gray-400 group-hover:text-gray-900 dark:group-hover:text-white" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"></path></svg>
                        <svg id="theme-toggle-light-icon" class="hidden w-5 h-5 text-gray-500 dark:text-gray-400 group-hover:text-gray-900 dark:group-hover:text-white" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z" fill-rule="evenodd" clip-rule="evenodd"></path></svg>
                        <span class="ms-3" id="theme-toggle-text">Toggle Theme</span>
                    </button>
                </li>
            </ul>

            <ul class="pt-4 mt-4 border-t border-gray-200 dark:border-gray-700">
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="flex items-center w-full p-2 text-red-600 rounded-lg hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-900/30 transition-colors">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                            </svg>
                            <span class="font-medium">Log Out</span>
                        </button>
                    </form>
                </li>
            </ul>

        </div>
    </aside>

    <div class="p-4 sm:ml-64">
        @yield('content')
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/flowbite.min.js"></script>
    
    <script>
        var themeToggleDarkIcon = document.getElementById('theme-toggle-dark-icon');
        var themeToggleLightIcon = document.getElementById('theme-toggle-light-icon');
        var themeToggleText = document.getElementById('theme-toggle-text');

        // Sesuaikan ikon saat halaman dimuat
        if (localStorage.getItem('color-theme') === 'dark' || (!('color-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            themeToggleLightIcon.classList.remove('hidden');
            themeToggleText.textContent = "Light Mode";
        } else {
            themeToggleDarkIcon.classList.remove('hidden');
            themeToggleText.textContent = "Dark Mode";
        }

        var themeToggleBtn = document.getElementById('theme-toggle');

        themeToggleBtn.addEventListener('click', function() {
            // Toggle ikon
            themeToggleDarkIcon.classList.toggle('hidden');
            themeToggleLightIcon.classList.toggle('hidden');

            // Ganti tema di Local Storage & HTML tag
            if (localStorage.getItem('color-theme')) {
                if (localStorage.getItem('color-theme') === 'light') {
                    document.documentElement.classList.add('dark');
                    localStorage.setItem('color-theme', 'dark');
                    themeToggleText.textContent = "Light Mode";
                } else {
                    document.documentElement.classList.remove('dark');
                    localStorage.setItem('color-theme', 'light');
                    themeToggleText.textContent = "Dark Mode";
                }
            } else {
                if (document.documentElement.classList.contains('dark')) {
                    document.documentElement.classList.remove('dark');
                    localStorage.setItem('color-theme', 'light');
                    themeToggleText.textContent = "Dark Mode";
                } else {
                    document.documentElement.classList.add('dark');
                    localStorage.setItem('color-theme', 'dark');
                    themeToggleText.textContent = "Light Mode";
                }
            }
        });
    </script>
</body>
</html>