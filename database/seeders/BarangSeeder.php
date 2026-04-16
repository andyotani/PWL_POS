<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BarangSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
    $data = [];
    $no = 1;

    for ($supplier = 1; $supplier <= 3; $supplier++) {
        for ($i = 1; $i <= 5; $i++) {
            $data[] = [
                'kategori_id' => rand(1,5),
                'supplier_id' => $supplier, // 5 barang per supplier
                'barang_kode' => 'BRG'.$no,
                'barang_nama' => 'Barang '.$no,
                'harga_beli' => rand(1000,5000),
                'harga_jual' => rand(6000,10000),
                'created_at' => now(),
                'updated_at' => now(),
            ];
            $no++;
        }
    }

    DB::table('m_barang')->insert($data);
    }
}
