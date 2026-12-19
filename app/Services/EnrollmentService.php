<?php
namespace App\Services;
use App\Models\{Enrollment,Offering,User};
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
class EnrollmentService {
    private function fail(string $message): never {
        throw ValidationException::withMessages(['krs'=>$message]);
    }
    public function add(User $student, Offering $offering): Enrollment {
        return DB::transaction(function () use ($student, $offering) {
            // Kunci mahasiswa dulu: dua request tidak menembus batas SKS.
            $student = User::whereKey($student->id)->lockForUpdate()
                ->firstOrFail();
            abort_unless($student->role === 'mahasiswa', 403);
            // Kunci kelas: dua mahasiswa tidak memesan kursi terakhir.
            $o = Offering::with('course')->whereKey($offering->id)
                ->lockForUpdate()->firstOrFail();
            if ($o->period !== config('academic.period')) {
                $this->fail('Periode kelas sudah tidak aktif.');
            }
            if (Enrollment::where('student_id',$student->id)
                ->where('offering_id',$o->id)->exists()) {
                $this->fail('Kelas sudah ada di KRS. Hapus yang ditolak dulu.');
            }
            $active = Enrollment::with('offering')
                ->where('student_id',$student->id)->where('period',$o->period)
                ->whereIn('status',['pending','approved'])->get();
            if ($active->contains(fn ($e)=>
                $e->offering->course_id === $o->course_id)) {
                $this->fail('Mata kuliah yang sama sudah dipilih.');
            }
            if ($active->sum('credits') + $o->credits >
                config('academic.max_credits')) {
                $this->fail('Total KRS melewati batas SKS.');
            }
            $used = Enrollment::where('offering_id',$o->id)
                ->whereIn('status',['pending','approved'])->count();
            if ($used >= $o->capacity) { $this->fail('Kuota kelas penuh.'); }
            foreach ($active as $e) {
                $old = $e->offering;
                if ((int) $old->day === (int) $o->day &&
                    $old->starts_at < $o->ends_at &&
                    $old->ends_at > $o->starts_at) {
                    $this->fail('Jadwal bentrok dengan KRS lain.');
                }
            }
            return Enrollment::create([
                'student_id'=>$student->id,'offering_id'=>$o->id,
                'period'=>$o->period,'course_code'=>$o->course->code,
                'course_name'=>$o->course->name,'credits'=>$o->credits,
                'status'=>'pending',
            ]);
        }, 3);
    }
}