<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;   // <-- add this
use Illuminate\Support\Str;          // <-- add this

class AddApiTokenToUsersSeeder extends Seeder
{
    public function run(): void
    {
        $users = DB::table('users')->get();

        foreach ($users as $user) {
            DB::table('users')
                ->where('id', $user->id)
                ->update(['api_token' => Str::random(60)]);
        }
    }
}
