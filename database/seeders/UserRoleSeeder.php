<?php

namespace Database\Seeders;
use Illuminate\Support\Facades\DB;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Insert some stuff
        DB::table('role_user')->insert(
            array(
                'id'      => 1,
                'user_id' => 1,
                'role_id' => 1,
            )
        );
    }
}
