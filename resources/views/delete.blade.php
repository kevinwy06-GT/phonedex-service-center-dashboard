@extends('layouts.main')
@section('title', 'Bulk Delete Smartphone')

@section('content')
    <div class="max-w-5xl mx-auto">
        
        @if(session('error'))
            <div class="p-4 mb-4 text-sm text-red-800 dark:text-red-400 rounded-lg bg-red-100 dark:bg-gray-800 font-medium border border-red-200 dark:border-red-800">
                {{ session('error') }}
            </div>
        @endif

        <a href="{{ route('dashboard') }}" class="inline-flex items-center text-sm font-medium text-blue-600 dark:text-blue-400 hover:underline mb-6">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Back to Dashboard
        </a>

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-red-200 dark:border-red-900/50 p-6 sm:p-8 relative overflow-hidden transition-colors duration-200">
            <div class="absolute top-0 left-0 w-full h-1 bg-red-500 dark:bg-red-600"></div>

            <h2 class="text-2xl font-bold text-red-700 dark:text-red-500 mb-2">Delete Smartphone Data</h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mb-6 border-b border-gray-200 dark:border-gray-700 pb-4">Select multiple smartphones below to delete them permanently from the database. This action cannot be undone.</p>

            <form method="GET" action="{{ route('smartphone.deletePage') }}" class="mb-4">   
                <div class="relative">
                    <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                        <svg class="w-4 h-4 text-gray-400 dark:text-gray-500" aria-hidden="true" fill="none" viewBox="0 0 20 20"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z"/></svg>
                    </div>
                    <input type="search" name="search" value="{{ request('search') }}" class="block w-full p-3 ps-10 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-red-500 focus:border-red-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-red-500 dark:focus:border-red-500 transition-colors" placeholder="Search specific models to delete" autocomplete="off">
                    <button type="submit" class="text-white absolute end-1.5 bottom-1.5 bg-gray-600 hover:bg-gray-700 focus:ring-4 focus:outline-none focus:ring-gray-300 font-medium rounded-lg text-sm px-4 py-1.5 dark:bg-gray-500 dark:hover:bg-gray-600">Filter</button>
                </div>
            </form>

            <form action="{{ route('smartphone.bulkDestroy') }}" method="POST" onsubmit="return confirm('WARNING: Are you sure you want to PERMANENTLY DELETE all selected smartphones?');">
                @csrf
                @method('DELETE')

                <div class="flex justify-between items-center bg-red-50 dark:bg-red-900/20 p-3 rounded-lg border border-red-100 dark:border-red-900/50 mb-4 transition-colors">
                    <span class="text-sm font-medium text-red-800 dark:text-red-400">Check the boxes to select data</span>
                    <button type="submit" class="text-white bg-red-600 hover:bg-red-700 focus:ring-4 focus:ring-red-300 font-medium rounded-lg text-sm px-5 py-2.5 flex items-center shadow-sm dark:bg-red-600 dark:hover:bg-red-700 dark:focus:ring-red-800">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                        Delete Selected Items
                    </button>
                </div>

                <div class="relative overflow-x-auto shadow-sm sm:rounded-lg border border-gray-200 dark:border-gray-700 mb-4">
                    <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-100 dark:bg-gray-700 dark:text-gray-300 border-b border-gray-200 dark:border-gray-700">
                            <tr>
                                <th scope="col" class="p-4 w-4">
                                    <div class="flex items-center">
                                        <input type="checkbox" onclick="toggleSelectAll(this)" class="w-4 h-4 text-red-600 bg-white border-gray-300 rounded focus:ring-red-500 dark:focus:ring-red-600 dark:ring-offset-gray-800 dark:bg-gray-700 dark:border-gray-600">
                                    </div>
                                </th>
                                <th scope="col" class="px-6 py-3">ID</th>
                                <th scope="col" class="px-6 py-3">Brand & Model</th>
                                <th scope="col" class="px-6 py-3">Price (IDR)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($smartphones as $hp)
                            <tr class="bg-white dark:bg-gray-800 border-b dark:border-gray-700 hover:bg-red-50 dark:hover:bg-gray-700/50 transition-colors">
                                <td class="p-4 w-4">
                                    <div class="flex items-center">
                                        <input type="checkbox" name="ids[]" value="{{ $hp->id }}" class="smartphone-checkbox w-4 h-4 text-red-600 bg-white border-gray-300 rounded focus:ring-red-500 dark:focus:ring-red-600 dark:ring-offset-gray-800 dark:bg-gray-700 dark:border-gray-600">
                                    </div>
                                </td>
                                <td class="px-6 py-4 font-semibold text-gray-400 dark:text-gray-500">#{{ $hp->id }}</td>
                                <th scope="row" class="px-6 py-4 font-medium text-gray-900 dark:text-white whitespace-nowrap">
                                    <span class="uppercase font-bold text-gray-500 dark:text-gray-400">{{ $hp->brand_name }}</span> <br>
                                    {{ $hp->model }}
                                </th>
                                <td class="px-6 py-4 font-semibold text-gray-900 dark:text-white">Rp {{ number_format($hp->price_idr, 0, ',', '.') }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="px-6 py-8 text-center text-gray-500 dark:text-gray-400 bg-white dark:bg-gray-800">No data found.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $smartphones->links() }}
                </div>
            </form>
        </div>
    </div>

    <script>
        function toggleSelectAll(source) {
            const checkboxes = document.querySelectorAll('.smartphone-checkbox');
            checkboxes.forEach(checkbox => {
                checkbox.checked = source.checked;
            });
        }
    </script>
@endsection