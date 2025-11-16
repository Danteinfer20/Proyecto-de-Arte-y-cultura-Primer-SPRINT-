<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EventAttendance extends Model
{
    use HasFactory;
    protected $fillable = ['event_id', 'user_id', 'status', 'guest_count', 'qr_code', 'checked_in', 'checked_in_at'];
    protected $casts = ['checked_in' => 'boolean', 'checked_in_at' => 'datetime'];
    
    public function event() { return $this->belongsTo(Event::class); }
    public function user() { return $this->belongsTo(User::class); }
    
    public function isConfirmed() { return $this->status === 'confirmed'; }
    public function markAsCheckedIn() { 
        $this->update(['checked_in' => true, 'checked_in_at' => now()]); 
    }
}