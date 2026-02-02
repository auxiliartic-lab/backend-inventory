<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CompanySeeder extends Seeder
{
    /**
     * Empresas con IDs 1-5 para que el frontend (Ecovitta, IBC, QBC, etc.) no reciba "company id invalid".
     * Incluye un sitio por empresa para validación de site_id.
     */
    public function run(): void
    {
        $now = now();

        $companies = [
            ['id' => 1, 'name' => 'Ecovitta', 'color' => null, 'logo' => null],
            ['id' => 2, 'name' => 'Industrias Básicas de Caldas', 'color' => null, 'logo' => null],
            ['id' => 3, 'name' => 'Química Básica Colombiana', 'color' => null, 'logo' => null],
            ['id' => 4, 'name' => 'Químicos del Cauca México', 'color' => null, 'logo' => null],
            ['id' => 5, 'name' => 'Químicos del Cauca S.A.S', 'color' => null, 'logo' => null],
        ];

        foreach ($companies as $row) {
            DB::table('companies')->updateOrInsert(
                ['id' => $row['id']],
                [
                    'id' => $row['id'],
                    'name' => $row['name'],
                    'color' => $row['color'],
                    'logo' => $row['logo'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }

        // Un sitio por empresa para que site_id 1, 2, 3, 4, 5 sea válido
        foreach ([1, 2, 3, 4, 5] as $id) {
            DB::table('sites')->updateOrInsert(
                ['id' => $id],
                [
                    'id' => $id,
                    'company_id' => $id,
                    'name' => 'Sede principal',
                    'address' => null,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }
    }
}
