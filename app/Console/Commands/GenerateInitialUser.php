<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class GenerateInitialUser extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'rbt:generate-initial-user';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generates an initial user if not already created';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        $exists = User::query()->exists();

        if ($exists) {
            $this->error('The initial super admin was already created. Please speak to an Administrator');

            return;
        }

        $password = Str::random();

        User::query()->create([
            'name'       => 'Super Admin',
            'email'      => 'admin@rbt.com',
            'password'   => Hash::make($password),
            'role'       => 'admin',
        ]);

        $this->info('The super admin was created. Use the following credentials to login:');

        $this->info('Email: admin@rbt.com');
        $this->info('Password: ' . $password);
    }
}
