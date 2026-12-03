<?php

namespace Database\Seeders;

use App\Models\ProjectCategory;
use Illuminate\Database\Seeder;

class ProjectCategorySeeder extends Seeder
{
    public function run(): void
    {
        // updateOrCreate: aman dijalankan berulang, data tidak dobel
        ProjectCategory::updateOrCreate(['slug' => 'web'], ['name' => 'Web']);
        ProjectCategory::updateOrCreate(['slug' => 'iot'], ['name' => 'IoT']);
    }
}