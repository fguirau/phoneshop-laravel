<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */

    public function run(): void
    {
        //Admin
        $admin = new User([
            'name'  => 'Administrador',
            'email'  => 'admin@phoneshop.es',
            'password'  => 'Admin1234',
        ]);
        $admin->rol = 'admin';
        $admin->save();

        //Cliente
        $cli = new User([
            'name'  => 'Cliente',
            'email'  => 'cliente@phoneshop.es',
            'password'  => 'Cli1234',
        ]);
        $cli->save();
    }
}
