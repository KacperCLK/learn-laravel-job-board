<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Employer;
use App\Models\Job;
use App\Models\JobApplication;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        User::factory()->create([
            "name"=> "Kacper",
            "email"=> "kacper@wp.pl",
        ]);

        User::factory()->count(400)->create();

        $users = User::all()->shuffle();

        for ($i = 0; $i < 50; $i++) {
            $employer = Employer::factory()->create([
                'user_id' => $users->pop()->id,
            ]);
        }

        $employers = Employer::all();

        for ($i = 0; $i < 100; $i++)
        {
            Job::factory()->create([
                'employer_id' => $employers->random()->id,
            ]);
        }

        foreach ($users as $user) {
            $jobs = Job::inRandomOrder()->take(rand(0,4))->get();

            foreach ($jobs as $job){
                JobApplication::factory()->create([
                    'job_id' => $job->id,
                    'user_id'=> $user->id,
                ]);
            }
        }

    }
}
