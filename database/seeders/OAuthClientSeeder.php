<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OAuthClientSeeder extends Seeder
{
    public function run()
    {
        DB::table('oauth_clients')->insert([
            'client_id' => 'sijadin-dev', // bisa lo tentuin sendiri
            'client_secret' => Str::random(40), // auto generate secret
            'redirect_uri' => 'com.example.absensi://callback',
        ]);
    }
}
