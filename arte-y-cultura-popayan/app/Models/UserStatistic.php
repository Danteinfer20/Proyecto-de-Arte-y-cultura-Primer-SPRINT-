<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserStatistic extends Model
{
    use HasFactory;
    protected $fillable = ['user_id', 'post_count', 'follower_count', 'following_count', 'event_count', 'attendance_count', 'average_rating', 'sales_count', 'total_revenue'];
    protected $casts = [
        'average_rating' => 'decimal:2', 
        'total_revenue' => 'decimal:2'
    ];
    
    public function user() { return $this->belongsTo(User::class); }
    
    public function updateStatistics() {
        $this->post_count = $this->user->posts()->count();
        $this->follower_count = $this->user->followers()->count();
        $this->following_count = $this->user->following()->count();
        $this->event_count = $this->user->eventsOrganized()->count();
        $this->attendance_count = $this->user->eventAttendances()->count();
        $this->sales_count = $this->user->orders()->count();
        $this->total_revenue = $this->user->orders()->sum('total_amount');
        $this->save();
    }
}