<?php
namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::where('email', 'admin@example.com')->first();
        if (! $user) {
            $user = new User();
        }
        $user->name     = 'admin';
        $user->email    = 'admin@example.com';
        $user->role     = 1;
        $user->password = 'admin@123';
        $user->save();
    }
}