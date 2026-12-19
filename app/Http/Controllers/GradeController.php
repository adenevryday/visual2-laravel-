<?php
namespace App\Http\Controllers;
use App\Models\{Enrollment,Grade,Offering};
use App\Services\GradeCalculator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class GradeController extends Controller {
    public function index(Request $r) {
        return view('teaching.index', [
            'classes'=>Offering::with('course')
                ->where('lecturer_id',$r->user()->id)->get(),
        ]);
    }
    public function show(Request $r, Offering $offering) {
        abort_unless((int) $offering->lecturer_id === $r->user()->id, 403);
        return view('teaching.show', [
            'offering'=>$offering->load('course'),
            'rows'=>$offering->enrollments()->with(['student','grade'])
                ->where('status','approved')->get(),
        ]);
    }
    public function store(Request $r, Enrollment $enrollment,
        GradeCalculator $calculator) {
        abort_unless((int) $enrollment->offering->lecturer_id ===
            $r->user()->id, 403);
        $v = $r->validate([
            'assignment'=>['required','numeric','between:0,100'],
            'midterm'=>['required','numeric','between:0,100'],
            'final_exam'=>['required','numeric','between:0,100'],
            'published'=>['nullable','boolean'],
        ]);
        DB::transaction(function () use ($r,$enrollment,$calculator,$v) {
            $e = Enrollment::whereKey($enrollment->id)
                ->lockForUpdate()->firstOrFail();
            abort_unless($e->status === 'approved', 403);
            $result = $calculator->calculate((float) $v['assignment'],
                (float) $v['midterm'], (float) $v['final_exam']);
            Grade::updateOrCreate(['enrollment_id'=>$e->id],
                array_merge($result, [
                    'assignment'=>$v['assignment'],'midterm'=>$v['midterm'],
                    'final_exam'=>$v['final_exam'],
                    'published'=>$r->boolean('published'),
                ]));
        });
        return back()->with('success','Nilai tersimpan.');
    }
}