<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;

class CreateAdmin extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:create-admin';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create an admin user';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $user = User::create([
            'name' => 'Admin PetCare',
            'email' => 'admin@petcare.com',
            'password' => bcrypt('admin123456'),
            'rol' => 'admin'
        ]);

        $this->info('Admin user created: ' . $user->email);
    }
}
