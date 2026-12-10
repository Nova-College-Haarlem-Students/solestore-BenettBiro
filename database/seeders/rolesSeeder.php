<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;

class RolesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         Role::insert([
        ['name' => 'admin'],
        ['name' => 'medewerker'],
        ['name' => 'klant'],
    ]);
        $roles = ['admin', 'medewerker', 'klant'];

        foreach ($roles as $name) {
            Role::create(['name' => $name]);
        }
    }
}