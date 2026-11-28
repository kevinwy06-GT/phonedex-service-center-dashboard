@extends('layouts.main')

@section('title', 'Riwayat Servis Perangkat - PhoneDex')

@section('content')
<div class="py-6">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header Info Perangkat -->
        <div class="bg-white dark:bg-gray-800 shadow-sm rounded-xl p-6 mb-6 border border-gray-200 dark:border-gray-700">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Riwayat Servis Perangkat</h2>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Menampilkan seluruh rekam jejak perbaikan untuk perangkat ini.</p>
                </div>
                <a href="{{ route('devices.index') }}" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-800 dark:text-gray-200 rounded-lg text-sm font-medium transition-colors">
                    Kembali
                </a>
            </div>
            
            <div class="mt-6 grid grid-cols-2 md:grid-cols-4 gap-4 border-t border-gray-200 dark:border-gray-700 pt-6">
                <div>
                    <span class="block text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Pemilik</span>
                    <span class="mt-1 block text-base font-medium text-gray-900 dark:text-white">{{ $device->user->name }}</span>
                </div>
                <div>
                    <span class="block text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Model Smartphone</span>
                    <span class="mt-1 block text-base font-medium text-gray-900 dark:text-white">{{ $device->smartphone->brand_name }} {{ $device->smartphone->model }}</span>
                </div>
                <div>
                    <span class="block text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Nomor IMEI</span>
                    <span class="mt-1 block font-mono text-sm text-indigo-600 dark:text-indigo-400">{{ $device->imei_number }}</span>
                </div>
                <div>
                    <span class="block text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Total Kunjungan</span>
                    <span class="mt-1 block text-base font-bold text-emerald-600 dark:text-emerald-400">{{ $device->serviceTransactions->count() }} Kali</span>
                </div>
            </div>
        </div>

        <!-- Tabel Riwayat Transaksi -->
        <div class="bg-white dark:bg-gray-800 shadow-sm rounded-xl overflow-hidden border border-gray-200 dark:border-gray-700">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                <thead class="bg-gray-50 dark:bg-gray-900/50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Tanggal & ID</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Keluhan</th>
                        <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Status</th>
                        <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Biaya</th>
                        <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse($device->serviceTransactions as $tx)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-bold text-gray-900 dark:text-white">#{{ $tx->id }}</div>
                                <div class="text-xs text-gray-500 dark:text-gray-400">{{ $tx->created_at->format('d M Y') }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-900 dark:text-white line-clamp-2" title="{{ $tx->issue_description }}">
                                    {{ Str::limit($tx->issue_description, 50) }}
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                @if($tx->status == 'pending')
                                    <span class="px-2.5 py-1 text-xs font-medium rounded-full bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-400">Pending</span>
                                @elseif($tx->status == 'in_progress')
                                    <span class="px-2.5 py-1 text-xs font-medium rounded-full bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-400">In Progress</span>
                                @elseif($tx->status == 'completed')
                                    <span class="px-2.5 py-1 text-xs font-medium rounded-full bg-emerald-100 text-emerald-800 dark:bg-emerald-900/30 dark:text-emerald-400">Completed</span>
                                @else
                                    <span class="px-2.5 py-1 text-xs font-medium rounded-full bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300">Batal</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium text-gray-900 dark:text-white">
                                Rp {{ number_format($tx->total_fee ?? 0, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                @if($tx->status == 'completed')
                                    <a href="{{ route('transactions.comparison', $tx->id) }}" class="inline-flex items-center text-sm text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-300 font-semibold">
                                        Lihat Hasil
                                    </a>
                                @else
                                    <a href="{{ route('transactions.show', $tx->id) }}" class="text-sm text-gray-500 hover:text-gray-900 dark:text-gray-400 dark:hover:text-gray-200">
                                        Detail
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-gray-500 dark:text-gray-400">
                                <p>Belum ada riwayat servis untuk perangkat ini.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>
@endsection