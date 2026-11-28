@extends('layouts.main')
@section('title', 'Edit Smartphone - ' . $hp->model)

@section('content')
    <div class="max-w-4xl mx-auto">
        <a href="{{ route('dashboard') }}" class="inline-flex items-center text-sm font-medium text-blue-600 dark:text-blue-400 hover:underline mb-6">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Back to Dashboard
        </a>

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 sm:p-8 transition-colors duration-200 ">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-6 border-b border-gray-200 dark:border-gray-700 pb-4">Edit Smartphone Specifications</h2>

            <form action="{{ route('smartphone.update', $hp->id) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Section 1: General -->
                <div class="mb-8">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-4 flex items-center text-blue-600 dark:text-blue-400">
                        <span class="bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-300 text-xs font-bold px-2.5 py-1 rounded-full mr-2">1</span>
                        General Information
                    </h3>
                    <div class="grid gap-6 md:grid-cols-2 bg-gray-50 dark:bg-gray-900/50 p-4 rounded-xl border border-gray-100 dark:border-gray-700 transition-colors">
                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-300">Brand Name</label>
                            <select name="brand_name" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 capitalize dark:bg-gray-700 dark:border-gray-600 dark:text-white" required>
                                @foreach($brands as $brand)
                                    <option value="{{ $brand }}" {{ $hp->brand_name == $brand ? 'selected' : '' }}>{{ $brand }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-300">Model Name</label>
                            <input type="text" name="model" value="{{ $hp->model }}" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white" required>
                        </div>
                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-300">Price (IDR)</label>
                            <input type="number" name="price" value="{{ $hp->price_idr }}" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white" required>
                        </div>
                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-300">Rating (0-100)</label>
                            <input type="number" name="rating" value="{{ $hp->rating }}" min="0" max="100" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                        </div>
                    </div>
                </div>

                <!-- Section 2: Hardware -->
                <div class="mb-8">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-4 flex items-center text-blue-600 dark:text-blue-400">
                        <span class="bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-300 text-xs font-bold px-2.5 py-1 rounded-full mr-2">2</span>
                        Performance & Hardware
                    </h3>
                    <div class="grid gap-6 md:grid-cols-3 bg-gray-50 dark:bg-gray-900/50 p-4 rounded-xl border border-gray-100 dark:border-gray-700">
                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-300">Processor</label>
                            <select name="processor_brand" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                @foreach($processors as $proc)
                                    <option value="{{ $proc }}" {{ $hp->processor_brand == $proc ? 'selected' : '' }}>{{ $proc }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-300">RAM (GB)</label>
                            <input type="number" name="ram_capacity" value="{{ $hp->ram_capacity }}" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                        </div>
                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-300">ROM (GB)</label>
                            <input type="number" name="internal_memory" value="{{ $hp->internal_memory }}" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                        </div>
                    </div>
                </div>

                <!-- Section 3: Camera -->
                <div class="mb-8">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-4 flex items-center text-blue-600 dark:text-blue-400">
                        <span class="bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-300 text-xs font-bold px-2.5 py-1 rounded-full mr-2">3</span>
                        Camera
                    </h3>
                    <div class="grid gap-6 md:grid-cols-4 bg-gray-50 dark:bg-gray-900/50 p-4 rounded-xl border border-gray-100 dark:border-gray-700">
                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-300">Rear Lenses</label>
                            <input type="number" name="num_rear_cameras" value="{{ $hp->num_rear_cameras }}" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                        </div>
                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-300">Primary Rear (MP)</label>
                            <input type="number" name="primary_camera_rear" value="{{ $hp->primary_camera_rear }}" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                        </div>
                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-300">Front Lenses</label>
                            <input type="number" name="num_front_cameras" value="{{ $hp->num_front_cameras }}" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                        </div>
                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-300">Primary Front (MP)</label>
                            <input type="number" name="primary_camera_front" value="{{ $hp->primary_camera_front }}" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                        </div>
                    </div>
                </div>

                <!-- Section 4: Battery & Charging -->
                <div class="mb-8">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-4 flex items-center text-blue-600 dark:text-blue-400">
                        <span class="bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-300 text-xs font-bold px-2.5 py-1 rounded-full mr-2">4</span>
                        Battery & Charging
                    </h3>
                    <div class="grid gap-6 md:grid-cols-2 bg-gray-50 dark:bg-gray-900/50 p-4 rounded-xl border border-gray-100 dark:border-gray-700">
                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-300">Battery (mAh)</label>
                            <input type="number" name="battery_capacity" value="{{ $hp->battery_capacity }}" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                        </div>
                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-300">Fast Charging (Watts)</label>
                            <input type="number" name="fast_charging" value="{{ $hp->fast_charging }}" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                        </div>
                    </div>
                </div>

                <!-- Section 5: Features -->
                <div class="mb-8">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-4 flex items-center text-blue-600 dark:text-blue-400">
                        <span class="bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-300 text-xs font-bold px-2.5 py-1 rounded-full mr-2">5</span>
                        Features
                    </h3>
                    <div class="bg-gray-50 dark:bg-gray-900/50 p-6 rounded-xl border border-gray-100 dark:border-gray-700 space-y-4">
                        <div class="flex items-center">
                            <input type="checkbox" name="has_5g" value="1" {{ $hp->has_5g ? 'checked' : '' }} class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500 dark:bg-gray-700">
                            <label class="ms-3 text-sm font-medium text-gray-700 dark:text-gray-300">Supports 5G</label>
                        </div>
                        <div class="flex items-center">
                            <input type="checkbox" name="has_nfc" value="1" {{ $hp->has_nfc ? 'checked' : '' }} class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500 dark:bg-gray-700">
                            <label class="ms-3 text-sm font-medium text-gray-700 dark:text-gray-300">Supports NFC</label>
                        </div>
                        <div class="flex items-center">
                            <input type="checkbox" name="has_ir_blaster" value="1" {{ $hp->has_ir_blaster ? 'checked' : '' }} class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500 dark:bg-gray-700">
                            <label class="ms-3 text-sm font-medium text-gray-700 dark:text-gray-300">IR Blaster</label>
                        </div>
                        <div class="flex items-center">
                            <input type="checkbox" name="extended_memory_available" value="1" {{ $hp->extended_memory_available ? 'checked' : '' }} class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500 dark:bg-gray-700">
                            <label class="ms-3 text-sm font-medium text-gray-700 dark:text-gray-300">Expandable Storage</label>
                        </div>
                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-500 dark:text-gray-400 ms-7">Max Storage Limit</label>
                            <input type="text" name="extended_upto" value="{{ $hp->extended_upto }}" class="bg-white border border-gray-300 text-gray-900 text-sm rounded-lg block w-4/12 p-2.5 ms-7 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                        </div>
                    </div>
                </div>

                <div class="flex justify-end pt-4 border-t border-gray-200 dark:border-gray-700">
                    <button type="submit" class="text-white bg-blue-700 hover:bg-blue-800 font-medium rounded-lg text-md px-6 py-3 transition-colors">
                        Update Dataset Record
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection