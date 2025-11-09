<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class ShowAllUsers extends Command
{
    protected $signature = 'users:show-all';
    protected $description = 'Show all users in database';

    public function handle()
    {
        $users = User::orderBy('id')->get();
        
        $this->info("All users in database:");
        $this->line("--------------------");
        
        foreach ($users as $user) {
            $this->line("ID: {$user->id}");
            $this->line("Name: {$user->name}");
            $this->line("Email: {$user->email}");
            $this->line("Role: {$user->role}");
            $this->line("Google ID: " . ($user->google_id ?? 'null'));
            $this->line("Active: " . ($user->is_active ? 'Yes' : 'No'));
            $this->line("Created: {$user->created_at}");
            $this->line("--------------------");
        }
        
        $this->info("Total users: " . $users->count());
    }
}
