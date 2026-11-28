<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Smartphone;


class SmartphoneController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $smartphones = Smartphone::when($search, function ($query, $search) {
            // 1. Memecah kalimat pencarian menjadi array kata (berdasarkan spasi)
            // Contoh: "Samsung s23" akan dipecah menjadi ["Samsung", "s23"]
            $words = explode(' ', $search);

            // 2. Melakukan perulangan untuk mencari setiap kata secara independen
            foreach ($words as $word) {
                $query->where(function ($q) use ($word) {
                    // Mencari kata tersebut di kolom model ATAU kolom brand_name
                    $q->where('model', 'like', "%{$word}%")
                      ->orWhere('brand_name', 'like', "%{$word}%");
                });
            }
        })->paginate(10)->appends(['search' => $search]); 

        return view('catalog', compact('smartphones', 'search'));
    }

    public function show($id)
    {
        // Mencari data smartphone berdasarkan ID, jika tidak ketemu otomatis memunculkan error 404
        $hp = Smartphone::findOrFail($id);
        
        return view('detail', compact('hp'));
    }

    public function create()
    {
        $brands = Smartphone::select('brand_name')->distinct()->whereNotNull('brand_name')->orderBy('brand_name')->pluck('brand_name');
        $processors = Smartphone::select('processor_brand')->distinct()->whereNotNull('processor_brand')->orderBy('processor_brand')->pluck('processor_brand');
        $os_list = Smartphone::select('os')->distinct()->whereNotNull('os')->orderBy('os')->pluck('os');

        return view('create', compact('brands', 'processors', 'os_list'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'brand_name'            => 'required|string',
            'model'                 => 'required|string|max:255',
            'price'                 => 'required|numeric',
            'rating'                => 'nullable|numeric|min:0|max:100',
            'processor_brand'       => 'nullable|string',
            'num_cores'             => 'nullable|numeric',
            'processor_speed'       => 'nullable|numeric',
            'battery_capacity'      => 'nullable|numeric',
            'fast_charging'         => 'nullable|numeric',
            'ram_capacity'          => 'nullable|numeric',
            'internal_memory'       => 'nullable|numeric',
            'screen_size'           => 'nullable|numeric',
            'refresh_rate'          => 'nullable|numeric',
            'resolution'            => 'nullable|string|max:255',
            'num_rear_cameras'      => 'nullable|numeric',
            'num_front_cameras'     => 'nullable|numeric',
            'os'                    => 'nullable|string',
            'primary_camera_rear'   => 'nullable|numeric',
            'primary_camera_front'  => 'nullable|numeric',
            'extended_upto'         => 'nullable|string|max:255',
        ]);

        $data = $request->all();

        if(isset($data['price'])) {
            $data['price'] = round($data['price'] / 192);
        }

        // Mengubah status checkbox menjadi boolean (1 atau 0)
        $data['has_5g']                    = $request->has('has_5g') ? 1 : 0;
        $data['has_nfc']                   = $request->has('has_nfc') ? 1 : 0;
        $data['has_ir_blaster']            = $request->has('has_ir_blaster') ? 1 : 0;
        $data['fast_charging_available']   = $request->has('fast_charging_available') ? 1 : 0;
        $data['extended_memory_available'] = $request->has('extended_memory_available') ? 1 : 0;

        Smartphone::create($data);

        return redirect()->route('catalog')->with('success', 'Data HP Baru Berhasil Disimpan!');
    }

    public function edit($id)
    {
        $hp = Smartphone::findOrFail($id);
        
        // Ambil data dropdown sama seperti di fungsi create
        $brands = Smartphone::select('brand_name')->distinct()->whereNotNull('brand_name')->orderBy('brand_name')->pluck('brand_name');
        $processors = Smartphone::select('processor_brand')->distinct()->whereNotNull('processor_brand')->orderBy('processor_brand')->pluck('processor_brand');
        $os_list = Smartphone::select('os')->distinct()->whereNotNull('os')->orderBy('os')->pluck('os');

        return view('edit', compact('hp', 'brands', 'processors', 'os_list'));
    }

    public function update(Request $request, $id)
{
    // 1. Cari data yang mau diedit
    $hp = Smartphone::findOrFail($id);

    // 2. Validasi (Lengkap sesuai dengan fungsi store)
    $request->validate([
        'brand_name'            => 'required|string',
        'model'                 => 'required|string|max:255',
        'price'                 => 'required|numeric',
        'rating'                => 'nullable|numeric|min:0|max:100',
        'processor_brand'       => 'nullable|string',
        'num_cores'             => 'nullable|numeric',
        'processor_speed'       => 'nullable|numeric',
        'battery_capacity'      => 'nullable|numeric',
        'fast_charging'         => 'nullable|numeric',
        'ram_capacity'          => 'nullable|numeric',
        'internal_memory'       => 'nullable|numeric',
        'screen_size'           => 'nullable|numeric',
        'refresh_rate'          => 'nullable|numeric',
        'resolution'            => 'nullable|string|max:255',
        'num_rear_cameras'      => 'nullable|numeric',
        'num_front_cameras'     => 'nullable|numeric',
        'os'                    => 'nullable|string',
        'primary_camera_rear'   => 'nullable|numeric',
        'primary_camera_front'  => 'nullable|numeric',
        'extended_upto'         => 'nullable|string|max:255',
    ]);

    $data = $request->all();

    // 3. Konversi IDR ke Rupee (INR) agar sesuai standar database
    if(isset($data['price'])) {
        $data['price'] = round($data['price'] / 192);
    }

    // 4. Update status checkbox (Jika tidak dicentang, kirim 0)
    $data['has_5g']                    = $request->has('has_5g') ? 1 : 0;
    $data['has_nfc']                   = $request->has('has_nfc') ? 1 : 0;
    $data['has_ir_blaster']            = $request->has('has_ir_blaster') ? 1 : 0;
    $data['fast_charging_available']   = $request->has('fast_charging_available') ? 1 : 0;
    $data['extended_memory_available'] = $request->has('extended_memory_available') ? 1 : 0;

    // 5. Simpan perubahan ke database
    $hp->update($data);

    return redirect()->route('catalog')->with('success', 'Data HP Berhasil Diperbarui!');
}

    public function deletePage(Request $request)
    {
        $search = $request->input('search');

        // Kita tampilkan data lebih banyak (50 per halaman) agar lebih enak saat hapus massal
        $smartphones = Smartphone::when($search, function ($query, $search) {
            $words = explode(' ', $search);
            foreach ($words as $word) {
                $query->where(function ($q) use ($word) {
                    $q->where('model', 'like', "%{$word}%")
                      ->orWhere('brand_name', 'like', "%{$word}%");
                });
            }
        })->paginate(50)->appends(['search' => $search]); 

        return view('delete', compact('smartphones', 'search'));
    }

    public function bulkDestroy(Request $request)
    {
        // Menangkap array ID dari checkbox yang dicentang
        $ids = $request->input('ids');

        if ($ids && is_array($ids) && count($ids) > 0) {
            // Hapus semua data yang ID-nya ada di dalam array tersebut
            Smartphone::whereIn('id', $ids)->delete();
            
            return redirect()->route('catalog')->with('success', count($ids) . ' data smartphone berhasil dihapus permanen!');
        }

        return redirect()->back()->with('error', 'Gagal! Kamu belum mencentang satupun data HP.');
    }
}
