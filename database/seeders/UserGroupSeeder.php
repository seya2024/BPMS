<?php

namespace Database\Seeders;

use App\Models\UserGroup;
use Illuminate\Database\Seeder;

class UserGroupSeeder extends Seeder
{
    public function run(): void
    {
        $groups = [
            ['name' => 'Branch Manager', 'description' => 'Branch manager user group', 'color' => '#1D4ED8'],
            ['name' => 'Operation Manager', 'description' => 'Branch operation manager user group', 'color' => '#0F766E'],
            ['name' => 'Customer Service Manager', 'description' => 'Customer service manager user group', 'color' => '#7C3AED'],
            ['name' => 'Customer Service Officer', 'description' => 'Customer service officer user group', 'color' => '#2563EB'],
            ['name' => 'Relationship Manager', 'description' => 'Relationship manager user group', 'color' => '#059669'],
            ['name' => 'Relationship Officer', 'description' => 'Relationship officer user group', 'color' => '#10B981'],
            ['name' => 'District Director', 'description' => 'District director user group', 'color' => '#B45309'],
            ['name' => 'HR Officer', 'description' => 'Human resources officer user group', 'color' => '#DC2626'],
            ['name' => 'Business Monitoring Officer', 'description' => 'Business monitoring and performance follow-up user group', 'color' => '#475569'],
            ['name' => 'Credit Officer', 'description' => 'Credit and loan officer user group', 'color' => '#9333EA'],
            ['name' => 'Digital Banking Officer', 'description' => 'Digital banking officer user group', 'color' => '#0891B2'],
            ['name' => 'Branch Accountant', 'description' => 'Branch accountant user group', 'color' => '#334155'],
            ['name' => 'System Administrator', 'description' => 'System administrator user group', 'color' => '#111827'],
        ];

        foreach ($groups as $group) {
            UserGroup::query()->firstOrCreate(
                ['name' => $group['name']],
                [
                    'description' => $group['description'],
                    'color' => $group['color'],
                    'is_active' => true,
                ]
            );
        }
    }
}
