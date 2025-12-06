<?php

namespace App\Console\Commands;

use App\Models\Admin;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class AdminAccount extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'make:admin {--email=} {--pass=}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create Admin Account';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $email = $this->option('email');
        $pass = $this->option('pass');
        Admin::create([
            'email' => $email,
            'password' => Hash::make($pass),
            'name' => 'Administrator',
        ]);

        return Command::SUCCESS;
    }
}
