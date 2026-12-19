<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Offering extends Model {
    protected $fillable = ['course_id','lecturer_id','period',
        'class_name','credits','capacity','day','starts_at','ends_at'];
    public function course() { return $this->belongsTo(Course::class); }
    public function lecturer() {
        return $this->belongsTo(User::class, 'lecturer_id');
    }
    public function enrollments() {
        return $this->hasMany(Enrollment::class);
    }
}