<?php
namespace Tests\Feature;
use App\Models\{Course,Enrollment,Grade,Offering,User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
class AcademicFlowTest extends TestCase {
    use RefreshDatabase;
    private function account(string $role): User {
        return User::create([
            'name'=>'Pengguna Uji','email'=>uniqid().'@kampus.test',
            'password'=>'PasswordUji2026!','role'=>$role,
        ]);
    }
    private function offering(array $extra = []): Offering {
        $c = Course::create(['code'=>uniqid('C'),
            'name'=>'Mata kuliah uji','credits'=>3]);
        return Offering::create(array_merge([
            'course_id'=>$c->id,'lecturer_id'=>$this->account('dosen')->id,
            'period'=>config('academic.period'),'class_name'=>'A',
            'credits'=>3,'capacity'=>2,'day'=>6,
            'starts_at'=>'08:00:00','ends_at'=>'09:00:00',
        ],$extra));
    }
    private function enrollment(User $u, Offering $o): Enrollment {
        return Enrollment::create([
            'student_id'=>$u->id,'offering_id'=>$o->id,'period'=>$o->period,
            'course_code'=>$o->course->code,'course_name'=>$o->course->name,
            'credits'=>$o->credits,'status'=>'approved',
        ]);
    }
    public function test_guest_redirected_to_login(): void {
        $this->get('/dashboard')->assertRedirect('/login');
    }
    public function test_student_cannot_open_admin_menu(): void {
        $this->actingAs($this->account('mahasiswa'))
            ->get('/admin/users')->assertForbidden();
    }
    public function test_login_correct_password(): void {
        $u = $this->account('mahasiswa');
        $this->post('/login',['email'=>$u->email,
            'password'=>'PasswordUji2026!'])->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($u);
    }
    public function test_duplicate_krs_is_rejected(): void {
        $u = $this->account('mahasiswa'); $o = $this->offering();
        $this->actingAs($u)->post('/mahasiswa/krs',[
            'offering_id'=>$o->id])->assertSessionHasNoErrors();
        $this->post('/mahasiswa/krs',['offering_id'=>$o->id])
            ->assertSessionHasErrors('krs');
        $this->assertDatabaseCount('enrollments',1);
    }
    public function test_full_capacity_is_rejected(): void {
        $o = $this->offering(['capacity'=>1]);
        $this->enrollment($this->account('mahasiswa'),$o);
        $this->actingAs($this->account('mahasiswa'))
            ->post('/mahasiswa/krs',['offering_id'=>$o->id])
            ->assertSessionHasErrors('krs');
    }
    public function test_credit_limit_is_rejected(): void {
        config(['academic.max_credits'=>2]); $o = $this->offering();
        $this->actingAs($this->account('mahasiswa'))
            ->post('/mahasiswa/krs',['offering_id'=>$o->id])
            ->assertSessionHasErrors('krs');
    }
    public function test_schedule_overlap_is_rejected(): void {
        $u = $this->account('mahasiswa'); $this->enrollment($u,$this->offering());
        $o = $this->offering(['starts_at'=>'08:30:00','ends_at'=>'09:30:00']);
        $this->actingAs($u)->post('/mahasiswa/krs',['offering_id'=>$o->id])
            ->assertSessionHasErrors('krs');
    }
    public function test_adjacent_schedule_is_allowed(): void {
        $u = $this->account('mahasiswa'); $this->enrollment($u,$this->offering());
        $o = $this->offering(['starts_at'=>'09:00:00','ends_at'=>'10:00:00']);
        $this->actingAs($u)->post('/mahasiswa/krs',['offering_id'=>$o->id])
            ->assertSessionHasNoErrors();
        $this->assertDatabaseCount('enrollments',2);
    }
    public function test_student_cannot_delete_another_krs(): void {
        $o = $this->offering();
        $e = $this->enrollment($this->account('mahasiswa'),$o);
        $e->update(['status'=>'pending']);
        $this->actingAs($this->account('mahasiswa'))
            ->delete('/mahasiswa/krs/'.$e->id)->assertForbidden();
        $this->assertDatabaseHas('enrollments',['id'=>$e->id]);
    }
    public function test_rejection_requires_reason(): void {
        $e = $this->enrollment($this->account('mahasiswa'),$this->offering());
        $e->update(['status'=>'pending']);
        $this->actingAs($this->account('admin'))
            ->put('/admin/approvals/'.$e->id,['status'=>'rejected'])
            ->assertSessionHasErrors('reason');
    }
    public function test_lecturer_cannot_grade_another_class(): void {
        $e = $this->enrollment($this->account('mahasiswa'),$this->offering());
        $this->actingAs($this->account('dosen'))
            ->post('/dosen/enrollments/'.$e->id.'/grade',[
                'assignment'=>80,'midterm'=>80,'final_exam'=>80,
            ])->assertForbidden();
        $this->assertDatabaseCount('grades',0);
    }
    public function test_draft_grade_hidden_from_student(): void {
        $u = $this->account('mahasiswa');
        $e = $this->enrollment($u,$this->offering());
        Grade::create(['enrollment_id'=>$e->id,'assignment'=>77.77,
            'midterm'=>77.77,'final_exam'=>77.77,'final_score'=>77.77,
            'letter'=>'B','point'=>3,'published'=>false]);
        $this->actingAs($u)->get('/mahasiswa/khs')
            ->assertOk()->assertDontSee('77.77');
    }
    public function test_weighted_ips_is_correct(): void {
        $u = $this->account('mahasiswa');
        foreach ([[3,'A',4,90],[2,'B',3,75]] as [$s,$l,$p,$score]) {
            $e = $this->enrollment($u,$this->offering(['credits'=>$s]));
            Grade::create(['enrollment_id'=>$e->id,'assignment'=>$score,
                'midterm'=>$score,'final_exam'=>$score,'final_score'=>$score,
                'letter'=>$l,'point'=>$p,'published'=>true]);
        }
        $this->actingAs($u)->get('/mahasiswa/khs')
            ->assertOk()->assertSee('3.60');
    }
}