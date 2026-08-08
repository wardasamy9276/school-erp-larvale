<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        
        $this->call(WhyChooseUsSeeder::class);
        $this->call(SchoolSliderSeeder::class);
       (OnlineClassSeeder::class);
        
        $this->call(ArticleSeeder::class);
    $this->call(VisionMissionSeeder::class);
    }
}