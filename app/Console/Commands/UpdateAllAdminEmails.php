<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class UpdateAllAdminEmails extends Command
{
    protected $signature = 'admin:update-all-emails';
    protected $description = 'Update ALL users with admin emails to have admin role';

    public function handle()
    {
        // อัปเดตผู้ใช้ทั้งหมดที่มี admin email
        $updated = User::whereIn('email', [
            'admin@childrenscafe.com',
            'manager@childrenscafe.com'
        ])->update(['role' => 'admin']);

        $this->info("Updated {$updated} users to admin role");

        // แสดงผู้ใช้ admin ทั้งหมด
        $admins = User::whereIn('email', [
            'admin@childrenscafe.com',
            'manager@childrenscafe.com'
        ])->get();

        $this->info("\nAdmin users after update:");
        foreach ($admins as $admin) {
            $this->line("ID: {$admin->id}, Email: {$admin->email}, Role: {$admin->role}, Google ID: " . ($admin->google_id ?? 'null'));
        }
    }
}
