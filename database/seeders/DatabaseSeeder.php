<?php

namespace Database\Seeders;

use App\Models\Member;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $members = [
            [
                "member_code" => "MBR000001",
                "name" => "Zhafari Irsyad",
                "email" => "zhafari1@gmail.com",
                "status" => "active",
                "balance" => "100000.00",
            ],
            [
                "member_code" => "MBR000002",
                "name" => "Irsyad Zhafari",
                "email" => "zhafari2@gmail.com",
                "status" => "active",
                "balance" => "250000.00",
            ],
            [
                "member_code" => "MBR000003",
                "name" => "John Doe",
                "email" => "johndoe@gmail.com",
                "status" => "inactive",
                "balance" => "50000.00",
            ],
            [
                "member_code" => "MBR000004",
                "name" => "Jane Doe",
                "email" => "janedoe@gmail.com",
                "status" => "inactive",
                "balance" => "150000.00",
            ],
        ];

        foreach ($members as $data) {
            $member = Member::updateOrCreate(
                [
                    "member_code" => $data["member_code"],
                ],
                [
                    "name" => $data["name"],
                    "email" => $data["email"],
                    "status" => $data["status"],
                ],
            );

            $member->wallet()->firstOrCreate(
                [],
                [
                    "balance" => $data["balance"],
                ],
            );
        }
    }
}
