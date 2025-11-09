<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class FixAdminRoles extends Command
{
    protected $signature = 'admin:fix-roles';
    protected $description = 'Fix admin roles for all admin emails';

    public function handle()
    {
        $adminEmails = [
            'admin@childrenscafe.com',
            'manager@childrenscafe.com'
        ];

        foreach ($adminEmails as $email) {
            // ค้นหาผู้ใช้ทั้งหมดที่มี email นี้
            $users = User::where('email', $email)->get();
            
            if ($users->count() > 0) {
                foreach ($users as $user) {
                    $user->update(['role' => 'admin']);
                    $this->info("Updated user ID {$user->id} ({$email}) to admin role");
                }
            } else {
                $this->warn("No user found with email {$email}");
            }
        }

        // แสดงผู้ใช้ทั้งหมดที่มี role admin
        $adminUsers = User::where('role', 'admin')->get();
        $this->info("\nCurrent admin users:");
        foreach ($adminUsers as $user) {
            $this->line("ID: {$user->id}, Name: {$user->name}, Email: {$user->email}, Role: {$user->role}");
        }

        $this->info("\nAdmin role fix completed!");
    }
}
