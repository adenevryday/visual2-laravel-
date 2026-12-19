<?php
namespace App\Http\Controllers;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Database\QueryException;
class CourseController extends Controller {
    public function index() {
        return view('courses.index',[
            'courses'=>Course::orderBy('code')->get(),
            'course'=>new Course,
        ]);
    }
    public function edit(Course $course) {
        return view('courses.index',[
            'courses'=>Course::orderBy('code')->get(),'course'=>$course
        ]);
    }
    private function valid(Request $r, ?Course $course = null): array {
        return $r->validate([
            'code'=>['required','string','max:20',
                Rule::unique('courses')->ignore($course?->id)],
            'name'=>['required','string','max:100'],
            'credits'=>['required','integer','between:1,6'],
        ]);
    }
    public function store(Request $r) {
        Course::create($this->valid($r));
        return redirect()->route('courses.index')
            ->with('success','Mata kuliah ditambahkan.');
    }
    public function update(Request $r, Course $course) {
        $course->update($this->valid($r, $course));
        return redirect()->route('courses.index')
            ->with('success','Mata kuliah diperbarui.');
    }
    public function destroy(Course $course) {
        try { $course->delete(); }
        catch (QueryException $e) {
            if ((string) $e->getCode() !== '23000') { throw $e; }
            return back()->withErrors([
                'course'=>'Mata kuliah sudah dipakai kelas.'
            ]);
        }
        return back()->with('success','Mata kuliah dihapus.');
    }
}