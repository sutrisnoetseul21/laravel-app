<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class Group extends Model {
    use HasFactory;
    protected $fillable = ['name', 'description'];

    // User yang tergabung dalam grup ini
    public function users() {
        return $this->belongsToMany(User::class); //
    }
    // Sesi ujian serentak yang di-assign ke grup ini
    public function scheduledExams() {
        return $this->belongsToMany(ScheduledExam::class);
    }
}