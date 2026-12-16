<?php

namespace Database\Seeders;

use App\Models\JobPosition;
use Illuminate\Database\Seeder;

class JobPositionsSeeder extends Seeder
{
    public function run(): void
    {
        $positions = [
            ['Branch Manager', 'BM', 'Branch-in-charge and first-level performance owner.'],
            ['Senior Customer Service Officer', 'CSO-SR', 'Customer service and daily transaction KPIs.'],
            ['Customer Service Officer', 'CSO-JR', 'Customer service and daily transaction KPIs.'],
            ['Relationship Officer', 'RO', 'Relationship management and business growth KPIs.'],
            ['Relationship Manager', 'RM', 'Relationship management and portfolio KPIs.'],
            ['Cashier', 'CASHIER', 'Cash handling and counter service KPIs.'],
            ['Operations Officer', 'OPS', 'Branch operations and control KPIs.'],
            ['Supervisor', 'SUPERVISOR', 'Immediate supervisor for daily performance verification.'],
            ['District Manager', 'DM', 'District-level cross-check and approval.'],
            ['HQ Performance Manager', 'HQ-PM', 'HQ consolidated performance monitoring.'],
        ];

        foreach ($positions as [$name, $code, $description]) {
            JobPosition::firstOrCreate(
                ['name' => $name],
                [
                    'code' => $code,
                    'description' => $description,
                    'is_active' => true,
                ]
            );
        }
    }
}
