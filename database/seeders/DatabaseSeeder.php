<?php

namespace Database\Seeders;

use App\Models\Letter;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(['email' => 'admin@arsip.test'], ['name' => 'Admin', 'password' => Hash::make('password123')]);

        $contoh = [
            ['masuk', '001/UND/2026', 'Undangan rapat koordinasi', 'Dinas Pendidikan', 'Undangan', 0],
            ['keluar', '002/PMH/2026', 'Permohonan izin kegiatan', 'Kantor Kecamatan', 'Permohonan', 1],
            ['masuk', '003/PBT/2026', 'Pemberitahuan jadwal libur', 'Kantor Pusat', 'Pemberitahuan', 2],
        ];

        foreach ($contoh as [$type, $number, $subject, $party, $category, $ago]) {
            Letter::firstOrCreate(['number' => $number], compact('type', 'subject', 'party', 'category') + ['date' => now()->subMonths($ago)]);
        }
    }
}
