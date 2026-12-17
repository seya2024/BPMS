<?php

namespace App\Filament\Resources\UserGroups\Pages;

use App\Filament\Resources\UserGroups\UserGroupResource;
use App\Models\User;
use Filament\Actions;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;
use Spatie\Permission\Models\Permission;

class ViewUserGroup extends ViewRecord
{
    protected static string $resource = UserGroupResource::class;

    protected \Filament\Support\Enums\Width|string|null $maxContentWidth = 'full';

    protected string $view = 'filament.resources.user-groups.pages.view-user-group';

    public function getViewData(): array
    {
        $this->record->loadMissing([
            'users' => fn ($q) => $q->with(['jobPosition'])->orderBy('name'),
            'permissions' => fn ($q) => $q->orderBy('name'),
        ]);

        $branchNames = \App\Models\Branch::whereIn('id', $this->record->users->pluck('branch_id')->filter())->pluck('name', 'id');

        return [
            'group' => $this->record,
            'members' => $this->record->users,
            'permissions' => $this->record->permissions,
            'branchNames' => $branchNames,
        ];
    }

    public function removeMemberAction(): Action
    {
        return Action::make('removeMember')->icon('heroicon-o-user-minus')
            ->label('Remove')
            ->color('danger')
            ->requiresConfirmation()
            ->modalHeading('Remove Employee from Group')
            ->modalDescription('Are you sure you want to remove this employee from this group?')
            ->modalSubmitActionLabel('Remove')
            ->action(function (array $arguments): void {
                $userId = (int) ($arguments['userId'] ?? 0);
                if (! $userId) {
                    return;
                }

                User::query()
                    ->where('id', $userId)
                    ->where('group_id', $this->record->id)
                    ->update(['group_id' => null]);

                $this->record->refresh();
                Notification::make()->title('Employee removed from group')->success()->send();
                $this->redirect(static::getResource()::getUrl('view', ['record' => $this->record]));
            });
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('back')
                ->label('Back')
                ->icon('heroicon-o-arrow-left')
                ->color('gray')
                ->url(static::getResource()::getUrl('index')),

            Actions\Action::make('assignPermissions')
                ->label('Assign Permissions')
                ->icon('heroicon-o-key')
                ->color('gray')
                ->modalHeading('Assign Permissions to Group')
                ->form([
                    Select::make('permissions')
                        ->label('Permissions')
                        ->multiple()
                        ->searchable()
                        ->preload()
                        ->options(function (): array {
                            return Permission::query()
                                ->orderBy('name')
                                ->get()
                                ->groupBy(fn (Permission $p) => $p->module_label)
                                ->map(fn ($items) => $items->mapWithKeys(fn (Permission $p) => [
                                    $p->id => ($p->display_name ?: $p->name) . ' (' . $p->name . ')',
                                ])->all())
                                ->toArray();
                        })
                        ->default(fn () => $this->record->permissions()->pluck('permissions.id')->all())
                        ->helperText('Selected permissions will be synced to this group. Permissions are grouped by model.'),
                ])
                ->action(function (array $data): void {
                    $ids = collect($data['permissions'] ?? [])->filter()->values()->all();
                    $this->record->permissions()->sync($ids);
                    $this->record->refresh();
                    Notification::make()->title('Group permissions updated')->success()->send();
                    $this->redirect(static::getResource()::getUrl('view', ['record' => $this->record]));
                }),

            Actions\Action::make('addEmployee')
                ->label('Add Employee')
                ->icon('heroicon-o-user-plus')
                ->color('primary')
                ->modalHeading('Add Employee to Group')
                ->form([
                    Select::make('user_ids')
                        ->label('Employees')
                        ->multiple()
                        ->searchable()
                        ->preload()
                        ->options(fn () => User::query()
                            ->where(function ($q) {
                                $q->whereNull('group_id')->orWhere('group_id', '!=', $this->record->id);
                            })
                            ->orderBy('name')
                            ->limit(500)
                            ->get()
                            ->mapWithKeys(fn (User $u) => [
                                $u->id => trim(($u->name ?? '') . ' (' . ($u->email ?? 'no-email') . ')'),
                            ])
                            ->all())
                        ->required()
                        ->helperText('Selected employees will be moved into this group.'),
                ])
                ->action(function (array $data): void {
                    $ids = collect($data['user_ids'] ?? [])->filter()->values();
                    if ($ids->isEmpty()) {
                        return;
                    }

                    User::query()->whereIn('id', $ids)->update(['group_id' => $this->record->id]);
                    $this->record->refresh();
                    $this->redirect(static::getResource()::getUrl('view', ['record' => $this->record]));

                    Notification::make()
                        ->title('Employees added to group')
                        ->body($ids->count() . ' employee(s) added to ' . $this->record->name . '.')
                        ->success()
                        ->send();
                }),

            Actions\EditAction::make(),
            Actions\DeleteAction::make()
                ->visible(fn () => $this->record->users()->count() === 0),
        ];
    }
}
