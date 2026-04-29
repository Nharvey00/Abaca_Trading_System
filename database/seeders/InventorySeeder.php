<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class InventorySeeder extends Seeder
{
    public function run(): void
    {
        DB::table('inventory')->insert([
            [
                'abaca_type'       => 'S1',
                'current_stock_kg' => 0.00,
                'last_updated'     => now(),
                'created_at'       => now(),
                'updated_at'       => now(),
            ],
            [
                'abaca_type'       => 'S2',
                'current_stock_kg' => 0.00,
                'last_updated'     => now(),
                'created_at'       => now(),
                'updated_at'       => now(),
            ],
            [
                'abaca_type'       => 'S3',
                'current_stock_kg' => 0.00,
                'last_updated'     => now(),
                'created_at'       => now(),
                'updated_at'       => now(),
            ],
            [
                'abaca_type'       => 'Residual',
                'current_stock_kg' => 0.00,
                'last_updated'     => now(),
                'created_at'       => now(),
                'updated_at'       => now(),
            ],
        ]);
    }
}