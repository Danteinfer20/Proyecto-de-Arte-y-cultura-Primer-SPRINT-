<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\User;
use App\Models\Category;
use App\Models\Location;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class EventsSeeder extends Seeder
{
    public function run()
    {
        $this->command->info('🔄 Creando eventos culturales...');

        // Obtener IDs existentes
        $organizer = User::where('user_type', 'organizer')->first();
        $artist = User::where('user_type', 'artist')->first();
        $teatro = Location::where('name', 'like', '%Teatro%')->first();
        $parque = Location::where('name', 'like', '%Parque%')->first();
        $centroCultural = Location::where('name', 'like', '%Centro Cultural%')->first();
        $categoriaMusica = Category::where('name', 'like', '%Música%')->first();
        $categoriaTeatro = Category::where('name', 'like', '%Teatro%')->first();
        $categoriaDanza = Category::where('name', 'like', '%Danza%')->first();

        $events = [
            [
                'user_id' => $organizer->id ?? 2,
                'category_id' => $categoriaMusica->id ?? 2,
                'location_id' => $teatro->id ?? 1,
                'title' => 'Concierto de Música Andina',
                'slug' => 'concierto-musica-andina',
                'description' => 'Un espectáculo musical que celebra las tradiciones andinas con instrumentos autóctonos y melodías ancestrales de la región.',
                'short_description' => 'Celebración de música tradicional andina',
                'start_date' => Carbon::now()->addDays(7),
                'end_date' => Carbon::now()->addDays(7)->addHours(3),
                'duration' => 180,
                'price' => 25000.00,
                'capacity' => 300,
                'available_spots' => 250,
                'status' => 'published',
                'type' => 'in_person',  // ✅ CORRECTO
                'requirements' => json_encode(['Entrada general', 'Recomendado para todas las edades']),
                'view_count' => 45,
                'attendance_count' => 50
            ],
            [
                'user_id' => $artist->id ?? 4,
                'category_id' => $categoriaTeatro->id ?? 3,
                'location_id' => $teatro->id ?? 1,
                'title' => 'Obra de Teatro: "Leyendas de Popayán"',
                'slug' => 'obra-teatro-leyendas-popayan',
                'description' => 'Una obra teatral que revive las leyendas y mitos más fascinantes de la historia de Popayán, con actuaciones locales.',
                'short_description' => 'Revive las leyendas de Popayán en teatro',
                'start_date' => Carbon::now()->addDays(14),
                'end_date' => Carbon::now()->addDays(14)->addHours(2),
                'duration' => 120,
                'price' => 15000.00,
                'capacity' => 200,
                'available_spots' => 180,
                'status' => 'published',
                'type' => 'in_person',  // ✅ CORRECTO
                'requirements' => json_encode(['Reserva recomendada', 'Duración 2 horas']),
                'view_count' => 78,
                'attendance_count' => 35
            ],
            [
                'user_id' => $organizer->id ?? 2,
                'category_id' => $categoriaDanza->id ?? 4,
                'location_id' => $parque->id ?? 4,
                'title' => 'Festival de Danza Folclórica',
                'slug' => 'festival-danza-folclorica',
                'description' => 'Gran festival al aire libre con grupos de danza folclórica de toda la región. Tradición, color y música en el corazón de Popayán.',
                'short_description' => 'Festival gratuito de danzas tradicionales',
                'start_date' => Carbon::now()->addDays(21),
                'end_date' => Carbon::now()->addDays(21)->addHours(5),
                'duration' => 300,
                'price' => 0.00,
                'capacity' => 800,
                'available_spots' => 800,
                'status' => 'published',
                'type' => 'in_person',  // ✅ CORRECTO
                'requirements' => json_encode(['Evento al aire libre', 'Llevar silla plegable']),
                'view_count' => 120,
                'attendance_count' => 200
            ],
            [
                'user_id' => $artist->id ?? 4,
                'category_id' => $categoriaMusica->id ?? 2,
                'location_id' => $centroCultural->id ?? 5,
                'title' => 'Taller de Iniciación Musical',
                'slug' => 'taller-iniciacion-musical',
                'description' => 'Taller práctico para principiantes interesados en aprender los fundamentos de la música y tocar instrumentos básicos.',
                'short_description' => 'Aprende los fundamentos de la música',
                'start_date' => Carbon::now()->addDays(10),
                'end_date' => Carbon::now()->addDays(10)->addHours(2),
                'duration' => 120,
                'price' => 50000.00,
                'capacity' => 25,
                'available_spots' => 15,
                'status' => 'published',
                'type' => 'in_person',  // ✅ CORRECTO
                'requirements' => json_encode(['Inscripción previa', 'Materiales incluidos']),
                'view_count' => 32,
                'attendance_count' => 10
            ],
            [
                'user_id' => $organizer->id ?? 2,
                'category_id' => $categoriaTeatro->id ?? 3,
                'location_id' => $teatro->id ?? 1,
                'title' => 'Teatro para Niños: "Aventuras Mágicas"',
                'slug' => 'teatro-ninos-aventuras-magicas',
                'description' => 'Obra teatral interactiva diseñada especialmente para el público infantil, con canciones, bailes y mucha diversión.',
                'short_description' => 'Obra interactiva para niños',
                'start_date' => Carbon::now()->addDays(5),
                'end_date' => Carbon::now()->addDays(5)->addHours(1.5),
                'duration' => 90,
                'price' => 10000.00,
                'capacity' => 150,
                'available_spots' => 120,
                'status' => 'published',
                'type' => 'in_person',  // ✅ CORRECTO
                'requirements' => json_encode(['Especial para niños de 3 a 10 años']),
                'view_count' => 67,
                'attendance_count' => 45
            ]
        ];

        $created = 0;
        foreach ($events as $event) {
            $existing = Event::where('slug', $event['slug'])->first();
            if (!$existing) {
                Event::create($event);
                $this->command->info("✅ Creado: {$event['title']}");
                $created++;
            } else {
                $this->command->info("⏭️  Ya existe: {$event['title']}");
            }
        }

        $this->command->info("🎉 Eventos creados: {$created} nuevos de " . count($events));
    }
}