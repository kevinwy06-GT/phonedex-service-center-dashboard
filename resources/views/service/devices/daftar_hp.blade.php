@extends('layouts.main')

@section('title', 'Daftar HP Pelanggan - PhoneDex')

@section('content')
    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h2 class="text-2xl font-bold text-gray-800 dark:text-white">
                        Database Perangkat Pelanggan
                    </h2>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                        Daftar perangkat fisik yang telah diregistrasi untuk keperluan servis.
                    </p>
                </div>
                <a href="{{ route('devices.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600 text-white text-sm font-medium rounded-lg shadow transition">
                    + Registrasi HP Baru
                </a>
            </div>

            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400 rounded-lg shadow-sm border border-green-200 dark:border-green-800">
                    {{ session('success') }}
                </div>
            @endif

            <div class="mb-4 flex justify-between items-center">
    <form action="{{ route('devices.index') }}" method="GET" class="flex items-center gap-2">
        <input type="text" name="search" value="{{ request('search') }}" 
               placeholder="Cari nama pelanggan..." 
               class="rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white text-sm focus:ring-indigo-500 focus:border-indigo-500 w-64">
        <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-sm font-medium transition">
            Cari
        </button>
        @if(request('search'))
            <a href="{{ route('devices.index') }}" class="text-sm text-gray-500 hover:underline">Reset</a>
        @endif
    </form>
</div>

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg border border-gray-200 dark:border-gray-700 transition-colors duration-200">
                <div class="relative overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-300 border-b dark:border-gray-600">
                            <tr>
                                <th scope="col" class="px-6 py-3">ID / Tanggal</th>
                                <th scope="col" class="px-6 py-3">Nama Pelanggan</th>
                                <th scope="col" class="px-6 py-3">Merek & Model</th>
                                <th scope="col" class="px-6 py-3">Spesifikasi Fisik</th>
                                <th scope="col" class="px-6 py-3 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($devices as $device)
                                <tr class="bg-white dark:bg-gray-800 border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                    <td class="px-6 py-4">
                                        <div class="font-medium text-gray-900 dark:text-white">#{{ $device->id }}</div>
                                        <div class="text-xs text-gray-500">{{ $device->created_at->format('d M Y') }}</div>
                                    </td>
                                    <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">
                                        {{ $device->user->name ?? 'User Terhapus' }}
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="font-bold text-gray-900 dark:text-white">{{ $device->smartphone->brand_name ?? '-' }}</div>
                                        <div>{{ $device->smartphone->model ?? '-' }}</div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div><span class="font-semibold text-xs uppercase">IMEI:</span> {{ $device->imei_number }}</div>
                                        <div><span class="font-semibold text-xs uppercase">Warna:</span> {{ $device->color }}</div>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <div class="flex items-center justify-center gap-3">
        <a href="{{ route('devices.history', $device->id) }}" 
           class="inline-flex items-center justify-center px-3 py-2 text-xs font-medium text-gray-700 bg-white border border-gray-300 rounded-lg shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-200 dark:bg-gray-800 dark:text-gray-300 dark:border-gray-600 dark:hover:bg-gray-700 dark:hover:border-gray-500 transition-all duration-200">
            <svg class="w-4 h-4 mr-1.5 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            Riwayat
        </a>

        <a href="{{ route('transactions.create', $device->id) }}" 
           class="inline-flex items-center justify-center px-3 py-2 text-xs font-medium text-white bg-indigo-600 border border-transparent rounded-lg shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:bg-indigo-500 dark:hover:bg-indigo-600 transition-all duration-200">
            <svg class="w-4 h-4 mr-1.5 opacity-90" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
            </svg>
            Buat Tiket
        </a>
    </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-8 text-center text-gray-500 dark:text-gray-400">
                                        Belum ada perangkat yang diregistrasi. Klik "Registrasi HP Baru" untuk memulai.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                @if($devices->hasPages())
                    <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700">
                        {{ $devices->links() }}
                    </div>
                @endif
            </div>
            
        </div>
    </div>
@endsection