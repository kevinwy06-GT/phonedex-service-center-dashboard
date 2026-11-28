@extends('layouts.main')

@section('title', 'Riwayat Servis - PhoneDex')

@section('content')
<div class="py-6">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="mb-4">
            <a href="{{ route('my-devices.index') }}" class="text-sm font-medium text-indigo-600 dark:text-indigo-400 hover:underline inline-flex items-center">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                Kembali ke Perangkat Saya
            </a>
        </div>

        <div class="bg-white dark:bg-gray-800 shadow-sm rounded-xl p-6 mb-6 border border-gray-200 dark:border-gray-700">
            <h2 class="text-xl font-bold text-gray-900 dark:text-white">{{ $device->smartphone->brand_name }} {{ $device->smartphone->model }}</h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 font-mono mt-1">IMEI: {{ $device->imei_number }}</p>
        </div>

        <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-4">Rekam Jejak Servis</h3>
        
        <div class="space-y-4">
            @forelse($device->serviceTransactions as $tx)
                <div class="bg-white dark:bg-gray-800 p-5 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm">
                    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-4 gap-2">
                        <div>
                            <span class="text-sm font-bold text-gray-900 dark:text-white">Tiket #{{ $tx->id }}</span>
                            <span class="text-xs text-gray-500 dark:text-gray-400 ml-2">{{ $tx->created_at->format('d M Y') }}</span>
                        </div>
                        <span class="px-2.5 py-1 text-xs font-bold rounded-full uppercase
                            {{ $tx->status === 'pending' ? 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-400' : 
                               ($tx->status === 'in_progress' ? 'bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-400' : 
                               ($tx->status === 'completed' ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/30 dark:text-emerald-400' : 'bg-gray-100 text-gray-800')) }}">
                            @if($tx->status === 'in_progress') In Progress @else {{ $tx->status }} @endif
                        </span>
                    </div>

                    <div class="mb-3">
                        <p class="text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1">Keluhan:</p>
                        <p class="text-sm text-gray-800 dark:text-gray-200">{{ $tx->issue_description }}</p>
                    </div>

                    @if($tx->repair_notes)
                    <div class="mb-3 bg-gray-50 dark:bg-gray-700/50 p-3 rounded-lg border border-gray-100 dark:border-gray-600">
                        <p class="text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1">Catatan Teknisi:</p>
                        <p class="text-sm text-gray-700 dark:text-gray-300 italic">"{{ $tx->repair_notes }}"</p>
                    </div>
                    @endif

                    @if($tx->total_fee)
                    <div class="mt-4 pt-4 border-t border-gray-100 dark:border-gray-700 flex justify-end">
                        <p class="text-sm text-gray-500 dark:text-gray-400 mr-3">Total Biaya:</p>
                        <p class="text-base font-bold text-indigo-600 dark:text-indigo-400">Rp {{ number_format($tx->total_fee, 0, ',', '.') }}</p>
                    </div>
                    @endif
                </div>
            @empty
                <div class="text-center py-8 bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700">
                    <p class="text-gray-500 dark:text-gray-400">Belum ada riwayat servis untuk perangkat ini.</p>
                </div>
            @endforelse
        </div>

    </div>
</div>
@endsection