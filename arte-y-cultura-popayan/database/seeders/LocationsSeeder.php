<?php

namespace Database\Seeders;

use App\Models\Location;
use Exception;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LocationsSeeder extends Seeder
{
    public function run()
    {
        $this->command->info('🔄 Iniciando LocationsSeeder...');

        // Limpiar tabla
        DB::table('locations')->delete();

        $locations = [
            [
                'name' => 'Teatro Municipal',
                'address' => 'Carrera 6 #10-14',
                'city' => 'Popayán',
                'state' => 'Cauca',
                'country' => 'Colombia',
                'postal_code' => '190001',
                'description' => 'Teatro histórico ubicado en el corazón de Popayán, escenario de obras culturales y eventos.',
                'capacity' => 500,
                'is_active' => true,
                'latitude' => 2.4415,
                'longitude' => -76.6062
            ],
            [
                'name' => 'Museo de Arte Religioso',
                'address' => 'Calle 4 #4-56',
                'city' => 'Popayán',
                'state' => 'Cauca',
                'country' => 'Colombia', 
                'postal_code' => '190001',
                'description' => 'Museo que alberga una importante colección de arte religioso colonial.',
                'capacity' => 200,
                'is_active' => true,
                'latitude' => 2.4418,
                'longitude' => -76.6065
            ],
            [
                'name' => 'Casa Museo Mosquera',
                'address' => 'Carrera 5 #4-38',
                'city' => 'Popayán',
                'state' => 'Cauca',
                'country' => 'Colombia',
                'postal_code' => '190001',
                'description' => 'Museo dedicado a la familia Mosquera, importante en la historia de Popayán.',
                'capacity' => 150,
                'is_active' => true,
                'latitude' => 2.4421,
                'longitude' => -76.6059
            ],
            [
                'name' => 'Parque Caldas',
                'address' => 'Entre calles 4 y 5 con carreras 6 y 7',
                'city' => 'Popayán',
                'state' => 'Cauca',
                'country' => 'Colombia',
                'postal_code' => '190001',
                'description' => 'Parque principal de Popayán, sede de eventos culturales y reuniones.',
                'capacity' => 1000,
                'is_active' => true,
                'latitude' => 2.4412,
                'longitude' => -76.6068
            ],
            [
                'name' => 'Centro Cultural Banco de la República',
                'address' => 'Calle 4 #1-47',
                'city' => 'Popayán',
                'state' => 'Cauca',
                'country' => 'Colombia',
                'postal_code' => '190001',
                'description' => 'Centro cultural con biblioteca, salas de exposición y eventos culturales.',
                'capacity' => 300,
                'is_active' => true,
                'latitude' => 2.4419,
                'longitude' => -76.6072
            ],
            [
                'name' => 'Galería de Arte Universidad del Cauca',
                'address' => 'Calle 5 #4-70',
                'city' => 'Popayán',
                'state' => 'Cauca',
                'country' => 'Colombia',
                'postal_code' => '190001',
                'description' => 'Galería de arte que exhibe obras de artistas locales y nacionales.',
                'capacity' => 100,
                'is_active' => true,
                'latitude' => 2.4423,
                'longitude' => -76.6060
            ],
            [
                'name' => 'Biblioteca Departamental',
                'address' => 'Carrera 6 #10-25',
                'city' => 'Popayán',
                'state' => 'Cauca',
                'country' => 'Colombia',
                'postal_code' => '190001',
                'description' => 'Biblioteca pública con amplia colección literaria y espacios culturales.',
                'capacity' => 250,
                'is_active' => true,
                'latitude' => 2.4416,
                'longitude' => -76.6064
            ],
            [
                'name' => 'Auditorio Universidad del Cauca',
                'address' => 'Calle 5 #4-50',
                'city' => 'Popayán',
                'state' => 'Cauca',
                'country' => 'Colombia',
                'postal_code' => '190001',
                'description' => 'Auditorio para conferencias, conciertos y eventos académicos.',
                'capacity' => 400,
                'is_active' => true,
                'latitude' => 2.4420,
                'longitude' => -76.6061
            ]
        ];

        $created = 0;
        foreach ($locations as $location) {
            try {
                Location::create($location);
                $this->command->info("✅ Creado: {$location['name']}");
                $created++;
            } catch (Exception $e) {
                $this->command->error("❌ Error creando {$location['name']}: " . $e->getMessage());
            }
        }

        $this->command->info("🎉 Total ubicaciones creadas: {$created} de " . count($locations));
        $this->command->info("📊 Verificación BD: " . Location::count() . " registros en locations");
    }
}