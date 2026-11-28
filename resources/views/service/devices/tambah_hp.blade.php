@extends('layouts.main')

@section('title', 'Registrasi HP Pelanggan - PhoneDex')

@section('content')
    <div class="py-6">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="mb-6">
                <h2 class="text-2xl font-bold text-gray-800 dark:text-white">
                    Registrasi Perangkat Servis
                </h2>
                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                    Daftarkan unit fisik smartphone yang dibawa oleh pelanggan sebelum masuk ke tahap diagnostik.
                </p>
            </div>

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 border border-gray-200 dark:border-gray-700 transition-colors duration-200">
                <form action="{{ route('devices.store') }}" method="POST">
                    @csrf

                    <div class="mb-5">
                        <label for="user_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Pemilik (Pelanggan)</label>
                        <select name="user_id" id="user_id" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" required>
                            <option value="" disabled selected>-- Pilih Akun Pelanggan --</option>
                            @foreach($customers as $customer)
                                <option value="{{ $customer->id }}" {{ old('user_id') == $customer->id ? 'selected' : '' }}>
                                    {{ $customer->name }} ({{ $customer->email }})
                                </option>
                            @endforeach
                        </select>
                        @error('user_id') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-5">
                        <label for="smartphone_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Tipe & Model Perangkat</label>
                        <select name="smartphone_id" id="smartphone_id" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" required>
                            <option value="" disabled selected>-- Cocokkan dengan Katalog Master --</option>
                            @foreach($smartphones as $phone)
                                <option value="{{ $phone->id }}" {{ old('smartphone_id') == $phone->id ? 'selected' : '' }}>
                                    {{ $phone->brand_name }} - {{ $phone->model }}
                                </option>
                            @endforeach
                        </select>
                        @error('smartphone_id') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-6">
                        <div>
                            <label for="imei_number" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Nomor IMEI</label>
                            <input type="text" name="imei_number" id="imei_number" value="{{ old('imei_number') }}" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="Ketik 15 digit IMEI" required>
                            @error('imei_number') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label for="color" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Warna Fisik HP</label>
                            <input type="text" name="color" id="color" value="{{ old('color') }}" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="Misal: Phantom Black, Aurora Blue" required>
                            @error('color') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="flex items-center justify-end space-x-3 border-t border-gray-200 dark:border-gray-700 pt-5">
                        <a href="{{ route('devices.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg shadow-sm text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                            Batal
                        </a>
                        <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600 transition">
                            Daftarkan Perangkat
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/choices.js/public/assets/styles/choices.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js"></script>

    <style>
        /* --- PENYESUAIAN LIGHT MODE (DEFAULT) --- */
        /* Kotak utama agar persis seperti input Tailwind */
        .choices__inner {
            border-radius: 0.5rem !important; 
            padding: 0.25rem 0.5rem !important; 
            background-color: #f9fafb !important; /* bg-gray-50 */
            border-color: #d1d5db !important; /* border-gray-300 */
            min-height: 42px !important;
            display: flex;
            align-items: center;
        }
        .choices__list--single {
            padding: 0 !important;
        }
        /* Kotak dropdown list */
        .choices__list--dropdown {
            border-radius: 0.5rem !important;
            margin-top: 4px !important;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06) !important;
            border-color: #d1d5db !important;
        }
        /* Kotak pencarian (Search Bar) di Light Mode */
        .choices__input.choices__input--cloned {
            border-radius: 0.375rem !important;
            background-color: #ffffff !important;
            border: 1px solid #d1d5db !important;
            color: #111827 !important;
        }

        /* --- PENYESUAIAN DARK MODE --- */
        /* Kotak utama di Dark Mode */
        .dark .choices__inner {
            background-color: #374151 !important; /* bg-gray-700 */
            border-color: #4b5563 !important; /* border-gray-600 */
        }
        /* Teks item yang terpilih di kotak utama */
        .dark .choices__inner .choices__item {
            color: #ffffff !important;
        }
        /* Kotak Dropdown List di Dark Mode */
        .dark .choices__list--dropdown {
            background-color: #374151 !important;
            border-color: #4b5563 !important;
        }
        /* Kotak pencarian (Search Bar) di Dark Mode - INI SOLUSI TULISAN TRANSPARAN */
        .dark .choices__input.choices__input--cloned {
            background-color: #1f2937 !important; /* bg-gray-800 */
            border-color: #4b5563 !important;
            color: #ffffff !important; /* Teks putih */
        }
        .dark .choices__input.choices__input--cloned::placeholder {
            color: #9ca3af !important; /* text-gray-400 */
        }
        /* Teks pilihan di dalam dropdown */
        .dark .choices__list--dropdown .choices__item--selectable {
            color: #d1d5db !important; /* text-gray-300 */
        }
        /* Warna latar & teks saat item disorot (hover) */
        .dark .choices__list--dropdown .choices__item--selectable.is-highlighted {
            background-color: #4b5563 !important; /* bg-gray-600 */
            color: #ffffff !important;
        }
        /* Warna pesan "No choices to choose from" */
        .dark .choices__list--dropdown .has-no-choices {
            color: #9ca3af !important;
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Aktifkan Searchbar untuk kolom Pelanggan
            const userSelect = new Choices('#user_id', {
                searchEnabled: true,
                itemSelectText: '', // Menghilangkan teks bawaan "Press to select"
                placeholder: true,
            });

            // Aktifkan Searchbar untuk kolom Smartphone
            const phoneSelect = new Choices('#smartphone_id', {
                searchEnabled: true,
                itemSelectText: '',
                placeholder: true,
            });
        });
    </script>
@endsection