<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class UpdateAdminRole extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'user:update-admin-role';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update admin role for specific email addresses';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $adminEmails = [
            'admin@childrenscafe.com',
            'manager@childrenscafe.com'
        ];

        foreach ($adminEmails as $email) {
            $user = User::where('email', $email)->first();
            if ($user) {
                $user->update(['role' => 'admin']);
                $this->info("Updated {$email} to admin role");
            } else {
                $this->warn("User with email {$email} not found");
            }
        }

        $this->info('Admin role update completed!');
    }
}
