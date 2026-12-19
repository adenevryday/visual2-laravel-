<?php
namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
class UserController extends Controller {
    public function index() {
        return view('users.index', ['users'=>User::orderBy('name')->get()]);
    }
    public function store(Request $request) {
        $v = $request->validate([
            'name'=>['required','string','max:100'],
            'email'=>['required','email','max:255','unique:users,email'],
            'role'=>['required',Rule::in(['dosen','mahasiswa'])],
            'student_no'=>['nullable','required_if:role,mahasiswa',
                'string','max:30','unique:users,student_no'],
            'staff_no'=>['nullable','required_if:role,dosen',
                'string','max:30','unique:users,staff_no'],
            'password'=>['required','string','min:12','confirmed'],
        ]);
        User::create([
            'name'=>$v['name'],'email'=>$v['email'],'role'=>$v['role'],
            'student_no'=>$v['role']==='mahasiswa' ? $v['student_no'] : null,
            'staff_no'=>$v['role']==='dosen' ? $v['staff_no'] : null,
            'password'=>$v['password'],
        ]);
        return back()->with('success','Akun berhasil dibuat.');
    }
}