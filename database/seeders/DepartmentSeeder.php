<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Category;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        $departments = [
            [
                'name' => 'City Engineering Office',
                'description' => 'Handles infrastructure, roads, bridges, and public works',
                'contact_email' => 'engineering@iriga.gov.ph',
                'categories' => ['Infrastructure'],
            ],
            [
                'name' => 'Sanitation Department',
                'description' => 'Handles waste management and cleanliness',
                'contact_email' => 'sanitation@iriga.gov.ph',
                'categories' => ['Garbage'],
            ],
            [
                'name' => 'Disaster Risk Reduction Office',
                'description' => 'Handles disaster response and emergency management',
                'contact_email' => 'drrmo@iriga.gov.ph',
                'categories' => ['Disaster'],
            ],
            [
                'name' => 'Public Safety Office',
                'description' => 'Handles public safety and security concerns',
                'contact_email' => 'safety@iriga.gov.ph',
                'categories' => ['Public Safety'],
            ],
            [
                'name' => "City Mayor's Office",
                'description' => 'Handles general concerns and corruption reports',
                'contact_email' => 'mayor@iriga.gov.ph',
                'categories' => ['Corruption', 'Others'],
            ],
        ];

        foreach ($departments as $deptData) {
            $categories = $deptData['categories'];
            unset($deptData['categories']);
            
            $department = Department::create($deptData);
            
            // Attach categories
            $categoryIds = Category::whereIn('name', $categories)->pluck('id');
            $department->categories()->attach($categoryIds);
        }
    }
}
