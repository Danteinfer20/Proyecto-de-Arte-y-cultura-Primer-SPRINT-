<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class EventAttendancesSeeder extends Seeder
{
    public function run()
    {
        $this->command->info('🔄 Creando asistencias a eventos...');

        $events = Event::all();
        $users = User::all();

        if ($events->isEmpty() || $users->isEmpty()) {
            $this->command->error('❌ Se necesitan eventos y usuarios para crear asistencias.');
            return;
        }

        $created = 0;
        // ✅ VALORES CORRECTOS SEGÚN LA RESTRICCIÓN
        $statuses = ['registered', 'attended', 'cancelled', 'waiting'];

        foreach ($events as $event) {
            // Determinar cuántos asistentes tendrá este evento (20-70% de usuarios)
            $attendanceCount = rand(
                ceil($users->count() * 0.2), 
                ceil($users->count() * 0.7)
            );
            
            // Mezclar usuarios y tomar una muestra única
            $eventUsers = $users->shuffle()->take($attendanceCount);
            
            foreach ($eventUsers as $user) {
                // Verificar si ya está registrado
                $existing = DB::table('event_attendances')
                    ->where('event_id', $event->id)
                    ->where('user_id', $user->id)
                    ->first();
                
                if (!$existing) {
                    $status = $statuses[array_rand($statuses)];
                    $ticketCount = rand(1, 4);
                    $totalPaid = $status === 'cancelled' ? 0 : ($ticketCount * rand(5000, 50000));
                    
                    $attendanceData = [
                        'event_id' => $event->id,
                        'user_id' => $user->id,
                        'status' => $status, // ✅ VALORES CORRECTOS
                        'ticket_count' => $ticketCount,
                        'total_paid' => $totalPaid,
                        'transaction_id' => 'TXN_' . strtoupper(uniqid()),
                        'notes' => $this->generateNotes($status, $user, $event),
                        'registered_at' => now()->subDays(rand(1, 30)),
                        'created_at' => now(),
                        'updated_at' => now()
                    ];

                    // Si asistió, agregar fecha de asistencia
                    if ($status === 'attended') {
                        $attendanceData['attended_at'] = $event->date 
                            ? $event->date->addHours(rand(1, 4)) 
                            : now()->subDays(rand(1, 7));
                    }

                    DB::table('event_attendances')->insert($attendanceData);
                    $created++;
                }
            }
            
            $this->command->info("   ✅ Evento '{$event->title}': {$eventUsers->count()} asistentes");
        }

        $this->command->info("🎉 Total asistencias creadas: {$created}");
        $this->showStatistics();
    }

    private function generateNotes($status, $user, $event)
    {
        $notes = [
            'registered' => [
                "Inscripción completada para {$event->title}",
                "Registro exitoso - {$user->name}",
                "Participante confirmado para el evento",
                "Inscripción temprana con descuento aplicado"
            ],
            'attended' => [
                "Asistencia confirmada al evento",
                "Participó activamente en {$event->title}",
                "Asistente puntual - Excelente participación",
                "Evento disfrutado exitosamente"
            ],
            'cancelled' => [
                "Cancelación por conflicto de horario",
                "No pudo asistir - Reembolso procesado",
                "Cancelación por emergencia personal",
                "Reagendado para próxima edición"
            ],
            'waiting' => [
                "En lista de espera - Cupo limitado",
                "Esperando confirmación de disponibilidad",
                "Posible asistente en caso de cancelación",
                "Interesado en participar si hay cupos"
            ]
        ];

        return $notes[$status][array_rand($notes[$status])];
    }

    private function showStatistics()
    {
        $this->command->info("\n📈 ESTADÍSTICAS DE ASISTENCIA:");
        
        $total = DB::table('event_attendances')->count();
        $this->command->info("   - Total registros: {$total}");
        
        // Estadísticas por status
        $statusStats = DB::table('event_attendances')
            ->groupBy('status')
            ->selectRaw('status, COUNT(*) as count, SUM(total_paid) as revenue')
            ->get();
            
        $this->command->info("   - Distribución por estado:");
        foreach ($statusStats as $stat) {
            $percentage = number_format(($stat->count / $total) * 100, 1);
            $revenue = number_format($stat->revenue);
            $this->command->info("     • {$stat->status}: {$stat->count} ({$percentage}%) - $ {$revenue}");
        }
    }
}