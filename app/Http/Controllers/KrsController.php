<?php
namespace App\Http\Controllers;
use App\Models\{Enrollment,Offering};
use App\Services\EnrollmentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class KrsController extends Controller {
    public function index(Request $r) {
        return view('krs.index', [
            'offerings'=>Offering::with(['course','lecturer'])
                ->where('period',config('academic.period'))->get(),
            'krs'=>Enrollment::with('offering')
                ->where('student_id',$r->user()->id)
                ->where('period',config('academic.period'))->get(),
        ]);
    }
    public function store(Request $r, EnrollmentService $service) {
        $v = $r->validate([
            'offering_id'=>['required','integer','exists:offerings,id'],
        ]);
        $service->add($r->user(), Offering::findOrFail($v['offering_id']));
        return back()->with('success','KRS ditambahkan, menunggu admin.');
    }
    public function destroy(Request $r, Enrollment $enrollment) {
        DB::transaction(function () use ($r,$enrollment) {
            $e = Enrollment::whereKey($enrollment->id)
                ->lockForUpdate()->firstOrFail();
            abort_unless($e->student_id === $r->user()->id, 403);
            abort_unless(in_array($e->status,['pending','rejected']), 403);
            $e->delete();
        });
        return back()->with('success','Baris KRS dihapus.');
    }
}