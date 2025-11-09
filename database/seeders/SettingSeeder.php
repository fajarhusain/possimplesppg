<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

final class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Setting::create([
            'website_name' => 'PATITECH POS',
            'address' => 'Jl. Tambakromo-Kayen KM. 03 Pati',
            'email' => 'admin@patitech.id',
            'phone' => '085255559216',
            'logo' => null,
        ]);
    }
}