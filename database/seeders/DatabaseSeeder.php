<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->updateDemoUser('dosen@example.com', 'eric@example.com', 'eric', 'dosen');
        $this->updateDemoUser('mahasiswa@example.com', 'vanessa@example.com', 'vanessa', 'mahasiswa');
    }

    private function updateDemoUser(string $oldEmail, string $newEmail, string $name, string $role): void
    {
        $user = User::whereIn('email', [$oldEmail, $newEmail])->first();

        if (! $user) {
            User::create([
                'name' => $name,
                'email' => $newEmail,
                'password' => Hash::make('password'),
                'role' => $role,
            ]);

            return;
        }

        $user->update([
            'name' => $name,
            'email' => $newEmail,
            'password' => Hash::make('password'),
            'role' => $role,
        ]);
    }
}
