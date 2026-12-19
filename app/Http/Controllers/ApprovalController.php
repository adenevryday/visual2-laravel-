<?php
namespace App\Http\Controllers;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
class ApprovalController extends Controller {
    public function index() {
        return view('approvals.index', [
            'rows'=>Enrollment::with(['student','offering'])
                ->where('period',config('academic.period'))
                ->where('status','pending')->orderBy('id')->get(),
        ]);
    }
    public function update(Request $r, Enrollment $enrollment) {
        $v = $r->validate([
            'status'=>['required',Rule::in(['approved','rejected'])],
            'reason'=>['nullable','required_if:status,rejected',
                'string','max:255'],
        ]);
        DB::transaction(function () use ($r,$enrollment,$v) {
            $e = Enrollment::whereKey($enrollment->id)
                ->lockForUpdate()->firstOrFail();
            abort_unless($e->period === config('academic.period'), 403);
            abort_unless($e->status === 'pending', 409);
            $e->update([
                'status'=>$v['status'],
                'reason'=>$v['status']==='rejected' ? $v['reason'] : null,
                'decided_by'=>$r->user()->id,'decided_at'=>now(),
            ]);
        });
        return back()->with('success','Keputusan KRS disimpan.');
    }
}