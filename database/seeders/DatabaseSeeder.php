<?php

namespace Database\Seeders;

use App\Models\Account;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $names = ['Northside Tech Meetups', 'Lakeshore Running Club', 'Summit Events Co'];

        foreach (array_combine(Account::DEMO_EMAILS, $names) as $email => $name) {
            Account::firstOrCreate(['email' => $email], ['name' => $name, 'password' => Account::DEMO_PASSWORD]);
        }
    }
}
