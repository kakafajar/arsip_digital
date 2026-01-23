<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Unit;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Units
        $unitSekretariat = Unit::create([
            'kode_unit' => 'A-01',
            'nama_unit' => 'Sekretariat Umum',
        ]);

        $unitSDM = Unit::create([
            'kode_unit' => 'B-02',
            'nama_unit' => 'Divisi SDM',
        ]);

        $unitOperaso = Unit::create([
            'kode_unit' => 'C-03',
            'nama_unit' => 'Divisi Operasional',
        ]);

        // Create Users
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@bulog.co.id',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'unit_id' => $unitSekretariat->id,
            'is_active' => true,
        ]);

        User::create([
            'name' => 'Staf Tata Usaha',
            'email' => 'staff@bulog.co.id',
            'password' => Hash::make('password'),
            'role' => 'staff',
            'unit_id' => $unitSDM->id,
            'is_active' => true,
        ]);

        User::create([
            'name' => 'Bapak Pimpinan',
            'email' => 'pimpinan@bulog.co.id',
            'password' => Hash::make('password'),
            'role' => 'pimpinan',
            'unit_id' => $unitSekretariat->id,
            'is_active' => true,
        ]);
    }
}
