<?php
namespace App\Console\Commands;
use App\Models\User;
use Illuminate\Console\Command;
class CreateAcademicAdmin extends Command {
    protected $signature = 'academic:admin';
    protected $description = 'Buat akun admin melalui terminal tepercaya';
    public function handle(): int {
        $name = trim((string) $this->ask('Nama admin'));
        $email = trim((string) $this->ask('Email admin'));
        $password = (string) $this->secret('Password minimal 12 karakter');
        $confirm = (string) $this->secret('Ulangi password');
        if (! $name || strlen($name)>100 || strlen($email)>255 ||
            ! filter_var($email,FILTER_VALIDATE_EMAIL) ||
            strlen($password)<12 || $password !== $confirm) {
            $this->error('Input tidak valid. Tidak ada akun dibuat.');
            return self::FAILURE;
        }
        if (User::where('email',$email)->exists()) {
            $this->error('Email sudah terdaftar. Akun tidak diubah.');
            return self::FAILURE;
        }
        User::create(compact('name','email','password')+['role'=>'admin']);
        $this->info('Admin dibuat. Simpan kredensial secara pribadi.');
        return self::SUCCESS;
    }
}