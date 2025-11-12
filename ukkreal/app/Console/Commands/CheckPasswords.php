<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class CheckPasswords extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'check:passwords';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check if user passwords are properly hashed with bcrypt';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('=== PASSWORD VERIFICATION TEST ===');
        $this->newLine();

        $users = User::all();
        $this->info("Found {$users->count()} users:");
        $this->newLine();

        foreach ($users as $user) {
            $this->line("User: {$user->email} (Role: {$user->role})");
            $this->line("Password Hash: " . substr($user->password, 0, 60) . "...");

            $isBcrypt = str_starts_with($user->password, '$2y$');
            $this->line("Hash starts with \$2y\$: " . ($isBcrypt ? '✅ YES' : '❌ NO'));

            $passwordWorks = Hash::check('password123', $user->password);
            $this->line("Password 'password123' works: " . ($passwordWorks ? '✅ YES' : '❌ NO'));
            $this->line("---");
        }

        $this->newLine();
        $this->info('=== LOGIN CREDENTIALS FOR TESTING ===');
        $this->table(
            ['Role', 'Email', 'Password'],
            [
                ['Admin', 'admin@example.com', 'password123'],
                ['Petugas', 'petugas@example.com', 'password123'],
                ['User', 'user@example.com', 'password123'],
            ]
        );

        return Command::SUCCESS;
    }
}
