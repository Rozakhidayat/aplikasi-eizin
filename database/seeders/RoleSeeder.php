<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Role::updateOrCreate([
            'name' => 'Admin'
        ],
        ['name' => 'Admin']
        );
        
        Role::updateOrCreate([
            'name' => 'Siswa'
        ],
        ['name' => 'Siswa']
        );

        Role::updateOrCreate([
            'name' => 'Guru'
        ],
        ['name' => 'Guru']
        );

        Role::updateOrCreate([
            'name' => 'Workstation'
        ],
        ['name' => 'Workstation']
        );
    }
}
