@extends('layouts.main')

@section('title', 'Penanganan Tiket Servis - PhoneDex')

@section('content')
<div class="py-6">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-2xl font-bold text-gray-800 dark:text-white mb-6">Penanganan Tiket #{{ $transaction->id }}</h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="space-y-6">
                <div class="bg-white dark:bg-gray-800 p-6 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm transition-colors">
                    <h3 class="font-bold text-gray-800 dark:text-white mb-4">Keluhan Pelanggan</h3>
                    <p class="text-gray-600 dark:text-gray-400">{{ $transaction->issue_description }}</p>
                </div>
                
                @if($preServiceMetric)
                <div class="bg-blue-50 dark:bg-blue-900/20 p-6 rounded-lg border border-blue-200 dark:border-blue-800 shadow-sm transition-colors">
                    <h3 class="font-bold text-blue-800 dark:text-blue-300 mb-4">Metrik Pre-Service</h3>
                    <ul class="text-sm text-gray-700 dark:text-gray-300 space-y-2">
                        <li><span class="font-semibold">Suhu:</span> {{ $preServiceMetric->temperature_celsius }}°C</li>
                        <li><span class="font-semibold">Baterai:</span> {{ $preServiceMetric->battery_health_percent }}%</li>
                        <li><span class="font-semibold">RAM:</span> {{ $preServiceMetric->ram_usage_mb }} MB</li>
                        <li><span class="font-semibold">Penyimpanan:</span> {{ $preServiceMetric->storage_used_gb }} GB</li>
                        <li><span class="font-semibold">CPU:</span> {{ $preServiceMetric->cpu_usage_percent }}%</li>
                    </ul>
                </div>
                @else
                <div class="bg-gray-50 dark:bg-gray-700 p-6 rounded-lg border border-gray-200 dark:border-gray-600 shadow-sm text-center text-sm text-gray-500 dark:text-gray-400 transition-colors">
                    Tidak ada data metrik Pre-Service.
                </div>
                @endif
            </div>

            <div class="bg-white dark:bg-gray-800 p-6 rounded-lg border border-gray-200 dark:border-gray-700 shadow-sm transition-colors">
                <h3 class="font-bold text-gray-800 dark:text-white mb-4">Update Penanganan</h3>
                
                <form action="{{ route('transactions.update', $transaction->id) }}" method="POST">
                    @csrf 
                    @method('PUT')
                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Catatan Perbaikan</label>
                        <textarea name="repair_notes" rows="4" class="w-full mt-1 rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-blue-500 focus:border-blue-500" placeholder="Tuliskan tindakan teknis yang sudah dilakukan..." required>{{ old('repair_notes', $transaction->repair_notes) }}</textarea>
                        @error('repair_notes') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Total Biaya (Rp)</label>
                        <div class="relative mt-1">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <span class="text-gray-500 dark:text-gray-400 sm:text-sm">Rp</span>
                            </div>
                            <input type="number" name="total_fee" value="{{ old('total_fee', $transaction->total_fee) }}" min="0" class="w-full pl-10 rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-blue-500 focus:border-blue-500" placeholder="0" required>
                        </div>
                        @error('total_fee') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Status</label>
                        <select name="status" class="w-full mt-1 rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-blue-500 focus:border-blue-500">
                            <option value="pending" {{ old('status', $transaction->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="in_progress" {{ old('status', $transaction->status) == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                            <option value="completed" {{ old('status', $transaction->status) == 'completed' ? 'selected' : '' }}>Completed (Selesai)</option>
                            <option value="cancelled" {{ old('status', $transaction->status) == 'cancelled' ? 'selected' : '' }}>Cancelled (Batal)</option>
                        </select>
                        @error('status') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div class="flex items-center justify-end space-x-3 border-t border-gray-200 dark:border-gray-700 pt-5">
                        <a href="{{ route('transactions.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg shadow-sm text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                            Batal
                        </a>
                        <button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600 text-white rounded-lg font-semibold shadow-sm transition">
                            Simpan Penanganan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection