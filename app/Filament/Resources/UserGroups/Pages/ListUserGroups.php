<?php

namespace App\Filament\Resources\UserGroups\Pages;

use App\Filament\Resources\UserGroups\UserGroupResource;
use App\Models\UserGroup;
use Filament\Actions;
use Filament\Resources\Pages\Page;

class ListUserGroups extends Page
{
    protected static string $resource = UserGroupResource::class;

    protected static ?string $title = 'User Groups';

    protected \Filament\Support\Enums\Width|string|null $maxContentWidth = 'full';

    protected string $view = 'filament.resources.user-groups.pages.list-user-groups';

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->url(UserGroupResource::getUrl('create')),
        ];
    }

    public function getViewData(): array
    {
        $groups = UserGroup::query()
            ->withCount('users')
            ->withCount('permissions')
            ->orderBy('name')
            ->get();

        return [
            'groups' => $groups,
        ];
    }
}
