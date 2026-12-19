<?php
namespace App\Http\Controllers;
use App\Models\{Course,Enrollment,Offering,User};
use Illuminate\Http\Request;
class DashboardController extends Controller {
    public function __invoke(Request $r) {
        $u = $r->user();
        $stats = match ($u->role) {
            'admin'=>[
                'Mahasiswa'=>User::where('role','mahasiswa')->count(),
                'Dosen'=>User::where('role','dosen')->count(),
                'Mata kuliah'=>Course::count(),
            ],
            'dosen'=>['Kelas saya'=>Offering::where('lecturer_id',$u->id)
                ->where('period',config('academic.period'))->count()],
            'mahasiswa'=>[
                'SKS aktif saya'=>Enrollment::where('student_id',$u->id)
                    ->where('period',config('academic.period'))
                    ->whereIn('status',['pending','approved'])->sum('credits'),
            ],
            default=>[],
        };
        return view('dashboard', compact('stats'));
    }
}