<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use App\Filament\Support\Notify;
use App\Models\UserGroup;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Pages\ViewRecord;
use Livewire\WithFileUploads;
class ViewUser extends ViewRecord
{
    use WithFileUploads;    protected static ?string $title = 'Employee Profile';
    protected static string $resource = UserResource::class;
    protected string $view = 'filament.resources.users.pages.view-user';

    public $photoUpload;
    public $credential_email;
    public $generated_password = null;

    public $assignment_district_id;
    public $assignment_branch_id;
    public $assignment_grade;
    public $assignment_position_id;
    public $assignment_effective_date;
    public $assignment_assigned_by;

    public function mount(int|string $record): void
    {
        parent::mount($record);
        $r = $this->record;
        $this->assignment_district_id = $r->district_id;
        $this->assignment_branch_id = $r->branch_id;
        $this->assignment_grade = $r->grade;
        $this->assignment_position_id = $r->job_position_id;
        $this->assignment_effective_date = optional($r->effective_date)->format('Y-m-d');
        $this->assignment_assigned_by = $r->assigned_by ?: auth()->id();
        $this->credential_email = $r->email;
    }

    public function updatedPhotoUpload(): void
    {
        $this->validate([
            'photoUpload' => 'image|max:2048',
        ]);

        $path = $this->photoUpload->store('employee-photos', 'public');
        $this->record->update(['photo' => $path]);
        $this->photoUpload = null;
        \App\Filament\Support\Notify::done('Photo updated', 'Employee photo updated.');
        $this->record->refresh();
    }

    public function saveCredential(): void
    {
        $data = $this->validate([
            'credential_email' => 'required|email|max:255|unique:users,email,' . $this->record->id,
        ]);

        $password = strtoupper(str()->random(8));
        $this->record->update([
            'email' => $data['credential_email'],
            'password' => $password, // hashed by model cast
            'must_change_password' => true,
            'is_active' => true,
            'status' => $this->record->status ?: 'active',
        ]);

        $this->generated_password = $password;
        \App\Filament\Support\Notify::done('Account created', 'OTP password generated for ' . ($this->record->name ?? 'employee') . '. Share it securely.');
        $this->record->refresh();
    }

    public function updatedAssignmentDistrictId($value): void
    {
        if ($value && $this->assignment_branch_id) {
            $belongs = \App\Models\Branch::where('id', $this->assignment_branch_id)->where('district_id', $value)->exists();
            if (! $belongs) {
                $this->assignment_branch_id = null;
            }
        }
    }

    public function saveAssignment(): void
    {
        $data = $this->validate([
            'assignment_district_id' => 'nullable|exists:districts,id',
            'assignment_branch_id' => 'nullable|exists:branches,id',
            'assignment_grade' => 'nullable|string|max:50',
            'assignment_position_id' => 'nullable|exists:job_positions,id',
            'assignment_effective_date' => 'nullable|date|after_or_equal:today',
            'assignment_assigned_by' => 'nullable|exists:users,id',
        ]);

        $payload = [
            'district_id' => $data['assignment_district_id'] ?: null,
            'branch_id' => $data['assignment_branch_id'] ?: null,
            'grade' => $data['assignment_grade'] ?: null,
            'job_position_id' => $data['assignment_position_id'] ?: null,
            'effective_date' => $data['assignment_effective_date'] ?: null,
            'assigned_by' => auth()->id(),
        ];

        $this->record->update($payload);

        \App\Models\EmployeeAssignment::create([
            'user_id' => $this->record->id,
        ] + $payload);

        if (!empty($data['assignment_branch_id'])) {
            $this->record->branches()->syncWithoutDetaching([$data['assignment_branch_id'] => ['is_primary' => true]]);
        }

        Notify::done('Assignment saved', 'Latest assignment was updated for ' . ($this->record->name ?? 'employee') . '.');
        $this->record->refresh();
    }

    protected function getHeaderActions(): array
    {
        return [
            \Filament\Actions\Action::make('back')
                ->label('Back')
                ->icon('heroicon-o-arrow-left')
                ->color('gray')
                ->url(\App\Filament\Resources\Users\UserResource::getUrl('index')),
            EditAction::make(),

            \Filament\Actions\ActionGroup::make([
                Action::make('activate')
                    ->label('Activate')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->action(function (): void {
                        $this->record->update(['is_active' => true, 'status' => 'active']);
                        Notify::done('Employee activated', $this->record->name . ' can now sign in and use the system.');
                    })
                    ->visible(fn () => ! $this->record->is_active || $this->record->status !== 'active'),
                Action::make('deactivate')
                    ->label('Deactivate')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->action(function (): void {
                        $this->record->update(['is_active' => false, 'status' => 'inactive']);
                        Notify::done('Employee deactivated', $this->record->name . ' can no longer sign in. Their data is kept and the account can be reactivated.');
                    })
                    ->visible(fn () => $this->record->is_active && $this->record->status === 'active'),
                Action::make('lock')
                    ->label('Lock')
                    ->icon('heroicon-o-lock-closed')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->action(function (): void {
                        $this->record->update(['is_locked' => true, 'status' => 'locked', 'locked_at' => now()]);
                        Notify::done('Employee locked', $this->record->name . ' is locked out until an administrator unlocks the account.');
                    })
                    ->visible(fn () => ! $this->record->is_locked),
                Action::make('unlock')
                    ->label('Unlock')
                    ->icon('heroicon-o-lock-open')
                    ->color('success')
                    ->requiresConfirmation()
                    ->action(function (): void {
                        $this->record->update(['is_locked' => false, 'status' => 'active', 'failed_login_attempts' => 0]);
                        Notify::done('Employee unlocked', $this->record->name . ' can sign in again. Failed sign-in attempts have been reset to zero.');
                    })
                    ->visible(fn () => $this->record->is_locked),
                Action::make('resetPassword')
                    ->label('Reset Password')
                    ->icon('heroicon-o-key')
                    ->color('warning')
                    ->form([
                        TextInput::make('new_password')->label('New Password')->password()->required()->confirmed()->minLength(8),
                        Toggle::make('force_change')->label('Force Password Change on Next Login')->default(false),
                    ])
                    ->action(function (array $data): void {
                        $this->record->update([
                            'password' => bcrypt($data['new_password']),
                            'must_change_password' => $data['force_change'] ?? false,
                            'password_changed_at' => now(),
                        ]);
                        Notify::done('Password reset', 'A new password was set for ' . $this->record->name . '.');
                    }),
                Action::make('forcePasswordChange')
                    ->label('Force Password Change')
                    ->icon('heroicon-o-exclamation-triangle')
                    ->color('warning')
                    ->requiresConfirmation()
                    ->action(function (): void {
                        $this->record->update(['must_change_password' => true]);
                        Notify::done('Password change required', $this->record->name . ' will be asked to set a new password at next sign-in.');
                    })
                    ->visible(fn () => ! $this->record->must_change_password),
                Action::make('revokeSessions')
                    ->label('Revoke Sessions')
                    ->icon('heroicon-o-arrow-right-on-rectangle')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->action(function (): void {
                        $count = $this->record->tokens()->delete();
                        Notify::done('Sessions revoked', $count > 0 ? $count . ' active session(s) ended for ' . $this->record->name . '.' : 'No active sessions found for ' . $this->record->name . '.');
                    }),
            ])->label('Account & Security')->icon('heroicon-m-shield-check')->button()->color('gray'),
        ];
    }
}