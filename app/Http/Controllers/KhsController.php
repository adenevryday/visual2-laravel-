<?php
namespace App\Http\Controllers;
use App\Models\Enrollment;
use Illuminate\Http\Request;
class KhsController extends Controller {
    public function index(Request $r) {
        $v = $r->validate(['period'=>['nullable','string','max:30']]);
        $period = $v['period'] ?? config('academic.period');
        $base = Enrollment::where('student_id',$r->user()->id);
        $periods = (clone $base)->select('period')->distinct()
            ->orderBy('period','desc')->pluck('period');
        $all = (clone $base)->with('grade')->where('period',$period)
            ->where('status','approved')->get();
        $rows = $all->filter(fn ($e)=>$e->grade?->published);
        $credits = $rows->sum('credits');
        $approvedCredits = $all->sum('credits');
        $weighted = $rows->sum(fn ($e)=>$e->credits * $e->grade->point);
        return view('khs.index',[
            'rows'=>$rows,'period'=>$period,'periods'=>$periods,
            'credits'=>$credits,'approvedCredits'=>$approvedCredits,
            'ips'=>$credits ? $weighted/$credits : null,
            'remaining'=>$all->count() - $rows->count(),
        ]);
    }
}