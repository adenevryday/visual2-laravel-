<?php
namespace Database\Seeders;
use App\Models\User;
use Illuminate\Database\Seeder;
class AdminSeeder extends Seeder {
    public function run(): void {
        if (! app()->environment(['local','testing'])) {
            throw new \RuntimeException('Seeder ini khusus lokal.');
        }
        $password = env('DEMO_ADMIN_PASSWORD');
        if (! $password || strlen($password) < 12) {
            throw new \RuntimeException('Isi password demo minimal 12 karakter.');
        }
        User::firstOrCreate(['email'=>'admin@kampus.test'], [
            'name'=>'Admin Akademik','role'=>'admin','password'=>$password
        ]);
    }
}