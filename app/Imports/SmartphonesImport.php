<?php

namespace App\Imports;

use App\Models\Smartphone;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class SmartphonesImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        return new Smartphone([
            'brand_name'                => $row['brand_name'],
            'model'                     => $row['model'],
            'price'                     => (int) $row['price'],
            'rating'                    => $row['rating'] == '' ? null : (float) $row['rating'],
            
            // Konversi True/False ke 1/0
            'has_5g'                    => $row['has_5g'] == 'True' ? 1 : 0,
            'has_nfc'                   => $row['has_nfc'] == 'True' ? 1 : 0,
            'has_ir_blaster'            => $row['has_ir_blaster'] == 'True' ? 1 : 0,
            
            // INI YANG SUDAH DIPERBAIKI (processor menjadi processor_brand)
            'processor_brand'           => $row['processor_brand'],
            
            // Konversi String Kosong dan Tipe Data
            'num_cores'                 => $row['num_cores'] == '' ? null : (int) $row['num_cores'],
            'processor_speed'           => $row['processor_speed'] == '' ? null : (float) $row['processor_speed'],
            
            'battery_capacity'          => $row['battery_capacity'] == '' ? null : (int) $row['battery_capacity'],
            'fast_charging_available'   => $row['fast_charging_available'] == '' ? null : (int) $row['fast_charging_available'],
            'fast_charging'             => $row['fast_charging'] == '' ? null : (float) $row['fast_charging'],
            
            'ram_capacity'              => $row['ram_capacity'] == '' ? null : (int) $row['ram_capacity'],
            'internal_memory'           => $row['internal_memory'] == '' ? null : (int) $row['internal_memory'],
            
            'screen_size'               => $row['screen_size'] == '' ? null : (float) $row['screen_size'],
            'refresh_rate'              => $row['refresh_rate'] == '' ? null : (int) $row['refresh_rate'],
            'resolution'                => $row['resolution'],
            'num_rear_cameras'          => $row['num_rear_cameras'] == '' ? null : (int) $row['num_rear_cameras'],
            'num_front_cameras'         => $row['num_front_cameras'] == '' ? null : (int) $row['num_front_cameras'],
            'os'                        => $row['os'],
            'primary_camera_rear'       => $row['primary_camera_rear'] == '' ? null : (int) $row['primary_camera_rear'],
            'primary_camera_front'      => $row['primary_camera_front'] == '' ? null : (int) $row['primary_camera_front'],
            'extended_memory_available' => $row['extended_memory_available'] == '' ? null : (int) $row['extended_memory_available'],
            'extended_upto'             => $row['extended_upto'],
        ]);
    }
}