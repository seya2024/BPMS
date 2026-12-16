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

class ViewUser extends ViewRecord
{
    protected static ?string $title = 'Employee Profile';
    protected static string $resource = UserResource::class;
    protected string $view = 'filament.resources.users.pages.view-user';

    protected function getHeaderActions(): array
    {
        return [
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
                Action::make('approve')
                    ->label('Approve')
                    ->icon('heroicon-o-check-badge')
                    ->color('success')
                    ->requiresConfirmation()
                    ->action(function (): void {
                        $this->record->update(['status' => 'active', 'is_active' => true, 'approved_by' => auth()->id(), 'approved_at' => now()]);
                        Notify::done('Employee approved', $this->record->name . ' is now active and can sign in.');
                    })
                    ->visible(fn () => $this->record->isPending()),
                Action::make('reject')
                    ->label('Reject')
                    ->icon('heroicon-o-x-mark')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->action(function (): void {
                        $this->record->update(['status' => 'inactive', 'is_active' => false]);
                        Notify::declined('Employee rejected', 'The request from ' . $this->record->name . ' was declined. The account stays inactive until approved.');
                    })
                    ->visible(fn () => $this->record->isPending()),
            ])->label('Account')->icon('heroicon-m-user')->button()->color('gray'),

            \Filament\Actions\ActionGroup::make([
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
            ])->label('Security')->icon('heroicon-m-lock-closed')->button()->color('gray'),
        ];
    }
}