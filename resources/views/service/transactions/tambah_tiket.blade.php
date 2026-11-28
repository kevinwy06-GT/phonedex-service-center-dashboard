@extends('layouts.main')

@section('title', 'Buat Tiket Servis - PhoneDex')

@section('content')
<div class="py-6">
    <div class="max-w-3xl mx-auto px-4">
        <h2 class="text-2xl font-bold text-gray-800 dark:text-white mb-6">Buat Tiket Servis Baru</h2>
        
        <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700">
            <form action="{{ route('transactions.store', $device->id) }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Keluhan Pelanggan</label>
                    <textarea name="issue_description" rows="4" class="mt-1 block w-full rounded-md border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white" required placeholder="Jelaskan masalah perangkat..."></textarea>
                </div>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Simpan Tiket</button>
            </form>
        </div>
    </div>
</div>
@endsection