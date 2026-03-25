<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TypeImputation;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1️⃣ Ajouter les services
        $services = [
            ['nom' => 'Service Administratif', 'created_at' => now(), 'updated_at' => now()],
            ['nom' => 'Service Financier', 'created_at' => now(), 'updated_at' => now()],
            ['nom' => 'Service RH', 'created_at' => now(), 'updated_at' => now()],
            ['nom' => 'Service Informatique', 'created_at' => now(), 'updated_at' => now()],
            ['nom' => 'Service Technique', 'created_at' => now(), 'updated_at' => now()],
        ];
        DB::table('services')->insert($services);

        // 2️⃣ Ajouter des TypeImputation liés au service Administratif
        $serviceAdmin = DB::table('services')->where('nom', 'Service Administratif')->first();
        TypeImputation::create([
            'libelle' => 'Externe',
            'service_id' => $serviceAdmin->id,
            'compte' => '656'
        ]);
        TypeImputation::create([
            'libelle' => 'Interne',
            'service_id' => $serviceAdmin->id,
            'compte' => '657'
        ]);

        // 3️⃣ Ajouter des indices
        $indices = [
            ['nom' => 'Indice A', 'created_at' => now(), 'updated_at' => now()],
            ['nom' => 'Indice B', 'created_at' => now(), 'updated_at' => now()],
            ['nom' => 'Indice C', 'created_at' => now(), 'updated_at' => now()],
            ['nom' => 'Indice D', 'created_at' => now(), 'updated_at' => now()],
        ];
        DB::table('indices')->insert($indices);
    }
}
