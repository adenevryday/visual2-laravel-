<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Enrollment extends Model {
    protected $fillable = ['student_id','offering_id','period',
        'course_code','course_name','credits','status','reason',
        'decided_by','decided_at'];
    public function student() {
        return $this->belongsTo(User::class, 'student_id');
    }
    public function offering() {
        return $this->belongsTo(Offering::class);
    }
    public function grade() { return $this->hasOne(Grade::class); }
}