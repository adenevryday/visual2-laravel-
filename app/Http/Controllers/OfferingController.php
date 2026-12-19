<?php
namespace App\Http\Controllers;
use App\Models\{Course,Offering,User};
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
class OfferingController extends Controller {
    public function index() {
        return view('offerings.index', [
            'offerings'=>Offering::with(['course','lecturer'])
                ->orderBy('period','desc')->get(),
            'courses'=>Course::orderBy('code')->get(),
            'lecturers'=>User::where('role','dosen')->get(),
        ]);
    }
    public function store(Request $r) {
        $v = $r->validate([
            'course_id'=>['required','integer','exists:courses,id'],
            'lecturer_id'=>['required','integer',
                Rule::exists('users','id')->where('role','dosen')],
            'class_name'=>['required','string','max:20',
                Rule::unique('offerings')->where(fn ($q)=>$q
                    ->where('course_id',$r->input('course_id'))
                    ->where('period',config('academic.period')))],
            'capacity'=>['required','integer','between:1,100'],
            'day'=>['required','integer','between:1,7'],
            'starts_at'=>['required','date_format:H:i'],
            'ends_at'=>['required','date_format:H:i','after:starts_at'],
        ]);
        $v['period'] = config('academic.period');
        $v['credits'] = Course::findOrFail($v['course_id'])->credits;
        Offering::create($v);
        return back()->with('success','Penawaran kelas dibuat.');
    }
}