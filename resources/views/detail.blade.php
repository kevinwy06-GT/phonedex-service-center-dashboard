@extends('layouts.main')
@section('title', 'Details - ' . $hp->model)

@section('content')
    <div class="max-w-4xl mx-auto">
        <a href="{{ route('dashboard') }}" class="inline-flex items-center text-sm font-medium text-blue-600 dark:text-blue-400 hover:underline mb-6">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Back to Dashboard
        </a>

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 sm:p-8 transition-colors duration-200">
            
            <div class="border-b border-gray-200 dark:border-gray-700 pb-6 mb-6 flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4">
                <div>
                    <span class="bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-300 text-xs font-semibold px-2.5 py-1 rounded uppercase tracking-wider">
                        {{ $hp->brand_name }}
                    </span>
                    <h1 class="text-3xl font-extrabold text-gray-900 dark:text-white mt-2">{{ $hp->model }}</h1>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Operating System: <span class="capitalize font-medium text-gray-700 dark:text-gray-300">{{ $hp->os ?? 'N/A' }}</span></p>
                </div>
                <div class="sm:text-right">
                    <p class="text-xs text-gray-400 dark:text-gray-500 uppercase font-semibold">Estimated Price (IDR)</p>
                    <p class="text-3xl font-black text-emerald-600 dark:text-emerald-400 mt-1">Rp {{ number_format($hp->price_idr, 0, ',', '.') }}</p>
                    <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">Dataset Rating: <span class="font-bold text-gray-700 dark:text-gray-300">{{ $hp->rating ?? 'N/A' }}/100</span></p>
                </div>
            </div>

            <div class="flex flex-wrap gap-2 mb-8">
                <span class="{{ $hp->has_5g ? 'bg-green-100 text-green-800 border-green-200 dark:bg-green-900/30 dark:text-green-400 dark:border-green-800' : 'bg-red-100 text-red-800 border-red-200 dark:bg-red-900/30 dark:text-red-400 dark:border-red-800' }} text-xs font-medium px-3 py-1 rounded-full border transition-colors">
                    {{ $hp->has_5g ? '✓ 5G Supported' : '✕ No 5G' }}
                </span>
                <span class="{{ $hp->has_nfc ? 'bg-green-100 text-green-800 border-green-200 dark:bg-green-900/30 dark:text-green-400 dark:border-green-800' : 'bg-red-100 text-red-800 border-red-200 dark:bg-red-900/30 dark:text-red-400 dark:border-red-800' }} text-xs font-medium px-3 py-1 rounded-full border transition-colors">
                    {{ $hp->has_nfc ? '✓ NFC Enabled' : '✕ No NFC' }}
                </span>
                <span class="{{ $hp->has_ir_blaster ? 'bg-green-100 text-green-800 border-green-200 dark:bg-green-900/30 dark:text-green-400 dark:border-green-800' : 'bg-red-100 text-red-800 border-red-200 dark:bg-red-900/30 dark:text-red-400 dark:border-red-800' }} text-xs font-medium px-3 py-1 rounded-full border transition-colors">
                    {{ $hp->has_ir_blaster ? '✓ IR Blaster' : '✕ No IR Blaster' }}
                </span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                
                <div class="bg-gray-50 dark:bg-gray-900/50 p-4 rounded-lg border border-gray-100 dark:border-gray-700 transition-colors">
                    <h3 class="text-md font-bold text-gray-800 dark:text-gray-200 border-b border-gray-200 dark:border-gray-700 pb-2 mb-3 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 5h10a2 2 0 012 2v10a2 2 0 01-2 2H7a2 2 0 01-2-2V7a2 2 0 012-2z"></path></svg>
                        Performance & Processor
                    </h3>
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between"><span class="text-gray-500 dark:text-gray-400">Processor Brand:</span> <span class="font-semibold text-gray-900 dark:text-white capitalize">{{ $hp->processor_brand ?? 'N/A' }}</span></div>
                        <div class="flex justify-between"><span class="text-gray-500 dark:text-gray-400">Core Count:</span> <span class="font-semibold text-gray-900 dark:text-white">{{ $hp->num_cores ? $hp->num_cores . ' Cores' : 'N/A' }}</span></div>
                        <div class="flex justify-between"><span class="text-gray-500 dark:text-gray-400">CPU Speed:</span> <span class="font-semibold text-gray-900 dark:text-white">{{ $hp->processor_speed ? $hp->processor_speed . ' GHz' : 'N/A' }}</span></div>
                    </div>
                </div>

                <div class="bg-gray-50 dark:bg-gray-900/50 p-4 rounded-lg border border-gray-100 dark:border-gray-700 transition-colors">
                    <h3 class="text-md font-bold text-gray-800 dark:text-gray-200 border-b border-gray-200 dark:border-gray-700 pb-2 mb-3 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 6.375c0 1.035-.84 1.875-1.875 1.875h-12.75c-1.035 0-1.875-.84-1.875-1.875v-1.5c0-1.035.84-1.875 1.875-1.875h12.75c1.035 0 1.875.84 1.875 1.875v1.5zM20.25 12c0 1.035-.84 1.875-1.875 1.875h-12.75c-1.035 0-1.875-.84-1.875-1.875v-1.5c0-1.035.84-1.875 1.875 1.875h12.75c1.035 0 1.875.84 1.875 1.875v1.5zM20.25 17.625c0 1.035-.84 1.875-1.875 1.875h-12.75c-1.035 0-1.875-.84-1.875-1.875v-1.5c0-1.035.84-1.875 1.875-1.875h12.75c1.035 0 1.875.84 1.875 1.875v1.5z"></path></svg>
                        Memory & Storage
                    </h3>
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between"><span class="text-gray-500 dark:text-gray-400">RAM Capacity:</span> <span class="font-semibold text-gray-900 dark:text-white">{{ $hp->ram_capacity ?? 'N/A' }} GB</span></div>
                        <div class="flex justify-between"><span class="text-gray-500 dark:text-gray-400">Internal Storage:</span> <span class="font-semibold text-gray-900 dark:text-white">{{ $hp->internal_memory ?? 'N/A' }} GB</span></div>
                        <div class="flex justify-between"><span class="text-gray-500 dark:text-gray-400">Expandable Storage:</span> <span class="font-semibold text-gray-900 dark:text-white">{{ $hp->extended_memory_available ? 'Supported' : 'Not Supported' }}</span></div>
                        @if($hp->extended_memory_available && $hp->extended_upto)
                        <div class="flex justify-between"><span class="text-gray-500 dark:text-gray-400">Expandable Up To:</span> <span class="font-semibold text-gray-900 dark:text-white">{{ $hp->extended_upto }}</span></div>
                        @endif
                    </div>
                </div>

                <div class="bg-gray-50 dark:bg-gray-900/50 p-4 rounded-lg border border-gray-100 dark:border-gray-700 transition-colors">
                    <h3 class="text-md font-bold text-gray-800 dark:text-gray-200 border-b border-gray-200 dark:border-gray-700 pb-2 mb-3 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 18a3.75 3.75 0 00.495-7.467 5.99 5.99 0 00-1.925 0A3.75 3.75 0 0012 18z"></path><path stroke-linecap="round" stroke-linejoin="round" d="M12 2.25c-5.385 0-9.75 4.365-9.75 9.75s4.365 9.75 9.75 9.75 9.75-4.365 9.75-9.75S17.385 2.25 12 2.25zM12 5.25a1.5 1.5 0 00-1.5 1.5v2.25a1.5 1.5 0 003 0V6.75A1.5 1.5 0 0012 5.25zM12 18.75a1.5 1.5 0 00-1.5 1.5v.008c0 .828.672 1.5 1.5 1.5s1.5-.672 1.5-1.5v-.008a1.5 1.5 0 00-1.5-1.5z"></path></svg>
                        Display Specifications
                    </h3>
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between"><span class="text-gray-500 dark:text-gray-400">Screen Size:</span> <span class="font-semibold text-gray-900 dark:text-white">{{ $hp->screen_size ?? 'N/A' }} Inches</span></div>
                        <div class="flex justify-between"><span class="text-gray-500 dark:text-gray-400">Refresh Rate:</span> <span class="font-semibold text-gray-900 dark:text-white">{{ $hp->refresh_rate ?? 'N/A' }} Hz</span></div>
                        <div class="flex justify-between"><span class="text-gray-500 dark:text-gray-400">Screen Resolution:</span> <span class="font-semibold text-gray-900 dark:text-white">{{ $hp->resolution ?? 'N/A' }}</span></div>
                    </div>
                </div>

                <div class="bg-gray-50 dark:bg-gray-900/50 p-4 rounded-lg border border-gray-100 dark:border-gray-700 transition-colors">
                    <h3 class="text-md font-bold text-gray-800 dark:text-gray-200 border-b border-gray-200 dark:border-gray-700 pb-2 mb-3 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z"></path></svg>
                        Battery & Charging
                    </h3>
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between"><span class="text-gray-500 dark:text-gray-400">Battery Capacity:</span> <span class="font-semibold text-gray-900 dark:text-white">{{ $hp->battery_capacity ?? 'N/A' }} mAh</span></div>
                        <div class="flex justify-between"><span class="text-gray-500 dark:text-gray-400">Fast Charging:</span> <span class="font-semibold text-gray-900 dark:text-white">{{ $hp->fast_charging_available ? 'Supported' : 'Not Supported' }}</span></div>
                        @if($hp->fast_charging_available && $hp->fast_charging)
                        <div class="flex justify-between"><span class="text-gray-500 dark:text-gray-400">Charging Power:</span> <span class="font-semibold text-emerald-600 dark:text-emerald-400 font-bold">{{ $hp->fast_charging }} Watts</span></div>
                        @endif
                    </div>
                </div>

                <div class="bg-gray-50 dark:bg-gray-900/50 p-4 rounded-lg border border-gray-100 dark:border-gray-700 md:col-span-2 transition-colors">
                    <h3 class="text-md font-bold text-gray-800 dark:text-gray-200 border-b border-gray-200 dark:border-gray-700 pb-2 mb-3 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 015.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 00-1.134-.175 2.31 2.31 0 01-1.64-1.055l-.822-1.316a2.192 2.192 0 00-1.736-1.039 48.774 48.774 0 00-5.232 0 2.192 2.192 0 00-1.736 1.039l-.821 1.316z"></path><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 11-9 0 4.5 4.5 0 019 0zM18.75 10.5h.008v.008h-.008V10.5z"></path></svg>
                        Camera Specifications
                    </h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                        <div>
                            <div class="flex justify-between"><span class="text-gray-500 dark:text-gray-400">Rear Cameras:</span> <span class="font-semibold text-gray-900 dark:text-white">{{ $hp->num_rear_cameras ?? 'N/A' }} Lenses</span></div>
                            <div class="flex justify-between"><span class="text-gray-500 dark:text-gray-400">Primary Rear Camera:</span> <span class="font-semibold text-blue-600 dark:text-blue-400 font-bold">{{ $hp->primary_camera_rear ?? 'N/A' }} MP</span></div>
                        </div>
                        <div>
                            <div class="flex justify-between"><span class="text-gray-500 dark:text-gray-400">Front Cameras:</span> <span class="font-semibold text-gray-900 dark:text-white">{{ $hp->num_front_cameras ?? 'N/A' }} Lenses</span></div>
                            <div class="flex justify-between"><span class="text-gray-500 dark:text-gray-400">Primary Front Camera:</span> <span class="font-semibold text-blue-600 dark:text-blue-400 font-bold">{{ $hp->primary_camera_front ?? 'N/A' }} MP</span></div>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>
@endsection