<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\Admin;
use App\Models\Role;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

class MakeSuperAdmin extends Command
{
    protected $signature = 'pagezo:make-super-admin {email : Email address} {--name= : Display name}';

    protected $description = 'Create the first Super Admin. They set up two-factor authentication at first sign-in.';

    public function handle(): int
    {
        $email = strtolower((string) $this->argument('email'));
        $name = (string) ($this->option('name') ?: $this->ask('Name', 'Super Admin'));

        if (Admin::withTrashed()->where('email', $email)->exists()) {
            $this->error('An admin with this email already exists.');

            return self::FAILURE;
        }

        $password = (string) $this->secret('Password (at least '.config('pagezo.admin.min_password_length').' characters)');
        $validator = Validator::make(['email' => $email, 'password' => $password], [
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:'.config('pagezo.admin.min_password_length')],
        ]);
        if ($validator->fails()) {
            $this->error($validator->errors()->first());

            return self::FAILURE;
        }

        Role::query()->firstOrCreate(['name' => 'Super Admin', 'guard_name' => 'admin']);
        $admin = Admin::query()->create(['name' => $name, 'email' => $email, 'password' => $password]);
        $admin->assignRole('Super Admin');

        $this->info("Super Admin created. Sign in at ".admin_route('admin.login'));

        return self::SUCCESS;
    }
}
