<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        Customer::create([
            'first_name' => 'Mark Lloyd',
            'last_name'  => 'Aleria',
            'email'      => 'marklloydaleria@gmail.com',
            'phone'      => '09665767940'
        ]);

        Customer::create([
            'first_name' => 'George',
            'last_name'  => 'Maotganon',
            'email'      => 'georgegwapo69@gmail.com',
            'phone'      => '0988721542'
        ]);


    }
}
