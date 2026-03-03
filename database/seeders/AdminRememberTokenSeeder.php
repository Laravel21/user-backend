<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB; 
 use Illuminate\Support\Str;

class AdminRememberTokenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
   public function run(): void 
   { 
    DB::table('users') ->where('email', 'admin@example.com') ->update([ 'remember_token' => Str::random(60), ]);
    }
}
