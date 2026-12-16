<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\JobPosition;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class BranchEmployeeSeeder extends Seeder
{
    public function run(): void
    {
        $positions = JobPosition::query()->pluck('id', 'name')->all();
        $password = Hash::make('Password@123');

        $templates = [
            ['key' => 'bm', 'name' => 'Branch Manager', 'position' => 'Branch Manager', 'role' => 'branch_manager', 'is_manager' => true],
            ['key' => 'cso', 'name' => 'Customer Service Officer', 'position' => 'Customer Service Officer', 'role' => 'employee', 'is_manager' => false],
            ['key' => 'ro', 'name' => 'Relationship Officer', 'position' => 'Relationship Officer', 'role' => 'employee', 'is_manager' => false],
            ['key' => 'cashier', 'name' => 'Cashier', 'position' => 'Cashier', 'role' => 'employee', 'is_manager' => false],
            ['key' => 'ops', 'name' => 'Operations Officer', 'position' => 'Operations Officer', 'role' => 'employee', 'is_manager' => false],
        ];

        // Ensure roles exist
        foreach (['branch_manager', 'employee', 'supervisor'] as $role) {
            Role::findOrCreate($role, 'web');
        }

        Branch::query()->with('district')->orderBy('id')->chunkById(100, function ($branches) use ($templates, $positions, $password) {
            foreach ($branches as $branch) {
                $code = strtolower(preg_replace('/[^A-Za-z0-9]+/', '', (string) $branch->code));
                if ($code === '') {
                    $code = 'branch'.$branch->id;
                }

                $managerId = null;

                foreach ($templates as $tpl) {
                    $email = "{$code}.{$tpl['key']}@bpms.local";
                    $name = trim($branch->name.' '.$tpl['name']);
                    $positionId = $positions[$tpl['position']] ?? null;

                    $user = User::query()->firstOrNew(['email' => $email]);
                    $user->fill([
                        'name' => $name,
                        'password' => $user->exists ? $user->password : $password,
                        'employee_number' => strtoupper($code).'-'.strtoupper($tpl['key']),
                        'job_title' => $tpl['name'],
                        'job_position_id' => $positionId,
                        'working_unit_type' => 'Branch',
                        'branch_id' => $branch->id,
                        'district_id' => $branch->district_id,
                        'supervisor_id' => $tpl['is_manager'] ? $user->supervisor_id : null,
                    ]);
                    $user->save();

                    if (! $user->hasRole($tpl['role'])) {
                        $user->assignRole($tpl['role']);
                    }

                    if ($tpl['is_manager']) {
                        $managerId = $user->id;
                    }
                }

                // Assign branch manager as supervisor for non-manager staff in this branch.
                if ($managerId) {
                    User::query()
                        ->where('branch_id', $branch->id)
                        ->where('working_unit_type', 'Branch')
                        ->whereNotNull('email')
                        ->where('email', 'like', $code.'.%@bpms.local')
                        ->where('id', '!=', $managerId)
                        ->update(['supervisor_id' => $managerId]);

                    // Manager reports to no one by default (can be set to district manager later).
                    User::query()->where('id', $managerId)->update(['supervisor_id' => null]);
                }
            }
        });
    }
}
