<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UnitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $units = [
            ['kode_unit' => 'WAPINCA', 'nama_unit' => 'Wapinca'],
            ['kode_unit' => 'ASMAN_OP', 'nama_unit' => 'Asman Operasional & Pelayanan Publik'],
            ['kode_unit' => 'ASMAN_AK', 'nama_unit' => 'Asman Akuntansi'],
            ['kode_unit' => 'SALES_ASST', 'nama_unit' => 'Sales Assistant'],
            ['kode_unit' => 'ASMAN_PK', 'nama_unit' => 'Asman Pengadaan Komoditas'],
            ['kode_unit' => 'ASMAN_BISNIS', 'nama_unit' => 'Asman Bisnis'],
            ['kode_unit' => 'ASMAN_ADM_KEU', 'nama_unit' => 'Asman Administrasi & Keuangan'],
            ['kode_unit' => 'KA_GUDANG', 'nama_unit' => 'Kepala Gudang'],
        ];

        foreach ($units as $unit) {
            DB::table('units')->updateOrInsert(
                ['kode_unit' => $unit['kode_unit']],
                $unit
            );
        }
    }
}
