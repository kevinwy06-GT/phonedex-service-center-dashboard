@extends('layouts.main')
@section('title', 'Dashboard - PhoneDash')

@section('content')
<div class="p-4 border-2 border-gray-200 dark:border-gray-700 border-dashed rounded-lg bg-white dark:bg-gray-800 min-h-[85vh] transition-colors duration-200">
    
    {{-- Notifikasi Sukses --}}
    @if(session('success'))
        <div class="p-4 mb-4 text-sm text-green-800 dark:text-green-400 rounded-lg bg-green-50 dark:bg-gray-700 font-medium border border-green-200 dark:border-green-800" role="alert">
            {{ session('success') }}
        </div>
    @endif

    <div class="mb-4">
        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Smartphone Dataset</h3>
    </div>

    {{-- Form Pencarian --}}
    <form method="GET" action="{{ route('catalog') }}" class="mb-4">   
        <div class="relative">
            <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                <svg class="w-4 h-4 text-gray-500 dark:text-gray-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z"/></svg>
            </div>
            <input type="search" name="search" value="{{ request('search') }}" class="block w-full p-4 ps-10 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500 transition-colors" placeholder="Search by model or brand names" autocomplete="off">
            <button type="submit" class="text-white absolute end-2.5 bottom-2.5 bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-4 py-2 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">Search</button>
        </div>
    </form>

    {{-- Tabel Data --}}
    <div class="relative overflow-x-auto shadow-md sm:rounded-lg border border-gray-200 dark:border-gray-700">
        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
            <thead class="text-xs text-gray-700 uppercase bg-gray-100 dark:bg-gray-700 dark:text-gray-300">
                <tr>
                    <th scope="col" class="px-6 py-3">ID</th>
                    <th scope="col" class="px-6 py-3">Brand & Model</th>
                    <th scope="col" class="px-6 py-3">Processor</th>
                    <th scope="col" class="px-6 py-3">RAM & ROM</th>
                    <th scope="col" class="px-6 py-3">Price (IDR)</th>
                    <th scope="col" class="px-6 py-3 text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($smartphones as $hp)
                <tr class="odd:bg-white even:bg-gray-50 odd:dark:bg-gray-800 even:dark:bg-gray-800/50 border-b dark:border-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors">
                    <td class="px-6 py-4 font-semibold text-gray-400 dark:text-gray-500">#{{ $hp->id }}</td>
                    <th scope="row" class="px-6 py-4 font-medium text-gray-900 dark:text-white whitespace-nowrap">
                        <span class="uppercase font-bold text-blue-600 dark:text-blue-400">{{ $hp->brand_name }}</span> <br>
                        {{ $hp->model }}
                    </th>
                    <td class="px-6 py-4 capitalize">{{ $hp->processor_brand ?? '-' }}</td>
                    <td class="px-6 py-4">{{ $hp->ram_capacity }}GB / {{ $hp->internal_memory }}GB</td>
                    <td class="px-6 py-4 font-semibold text-gray-900 dark:text-white">Rp {{ number_format($hp->price_idr ?? 0, 0, ',', '.') }}</td>
                    <td class="px-6 py-4 flex justify-center items-center gap-6">
                        <a href="{{ route('smartphone.detail', $hp->id) }}" class="font-medium text-blue-600 dark:text-blue-400 hover:underline">Detail</a>
                        @if(auth()->user()->role === 'admin')
                            <a href="{{ route('smartphone.edit', $hp->id) }}" class="font-medium text-amber-500 dark:text-amber-400 hover:underline">Edit</a>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-4 text-center text-gray-500 dark:text-gray-400">No data found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        <div class="p-4 bg-white dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700">
            {{ $smartphones->links() }}
        </div>
    </div>
</div>
@endsection