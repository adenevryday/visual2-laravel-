<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Grade extends Model {
    protected $fillable = ['enrollment_id','assignment','midterm',
        'final_exam','final_score','letter','point','published'];
    protected function casts(): array {
        return ['published'=>'boolean'];
    }
    public function enrollment() {
        return $this->belongsTo(Enrollment::class);
    }
}