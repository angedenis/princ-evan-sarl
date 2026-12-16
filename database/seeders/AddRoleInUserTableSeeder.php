<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class AddRoleInUserTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::all();
        foreach ($users as $key => $user) {
            $profil_id = $user->user_profil_id ;

            switch ($profil_id) {
                case 7:
                    User::where('user_id' , $user->user_id)->update([
                        'role_id' => 1
                    ]);

                    break;

                default:
                    User::where('user_id' , $user->user_id)->update([
                        'role_id' => 2
                    ]);
                    break;
            }

        }
    }
}
