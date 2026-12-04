<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use ILLuminate\suppport\facades\Hashs;

class Adminseeder extends Seeder
{
    
    public function run(): void
    {
        user::updateOrCeeate([
            'email'=>'mutiara@gmail.com'],
            [
                'nama'=>'mutiara',
                'password'=>Hash::make('mutiara123'),
                'role'=>'mutiara'           
                 ]
        );
    }
}
