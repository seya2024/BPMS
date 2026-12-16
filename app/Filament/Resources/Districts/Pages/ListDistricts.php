<?php

namespace App\Filament\Resources\Districts\Pages;

use App\Filament\Resources\Districts\DistrictResource;
use App\Models\District;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;

class ListDistricts extends ListRecords
{
    protected static string $resource = DistrictResource::class;
    protected string $view = 'filament.resources.districts.pages.list-districts';

    public string $viewMode = 'grid';
    public string $classification = 'all';

    protected $queryString = ['viewMode', 'classification'];

    public function editDistrictAction(): Action
    {
        return Action::make('editDistrict')
            ->label('Edit')
            ->modalHeading('Edit District')
            ->fillForm(fn (array $arguments): array => District::query()->whereKey($arguments['record'])->first()?->only(['name','location_type']) ?? [])
            ->form([
                TextInput::make('name')->label('Name')->required()->maxLength(255),
                Select::make('location_type')->label('Classification')->options([
                    'City' => 'City',
                    'Upcountry' => 'Upcountry',
                ])->required(),
            ])
            ->action(function (array $data, array $arguments): void {
                District::query()->whereKey($arguments['record'])->update($data);
                $this->redirect(DistrictResource::getUrl('index', ['viewMode' => $this->viewMode, 'classification' => $this->classification]));
            });
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('listView')
                ->label('List View')
                ->icon('heroicon-o-list-bullet')
                ->color($this->viewMode === 'list' ? 'primary' : 'gray')
                ->outlined()->size('sm')->action(fn () => $this->viewMode = 'list'),
            Action::make('gridView')
                ->label('Grid View')
                ->icon('heroicon-o-squares-2x2')
                ->color($this->viewMode === 'grid' ? 'primary' : 'gray')
                ->outlined()->size('sm')->action(fn () => $this->viewMode = 'grid'),
            CreateAction::make()->createAnother(true)->label('Add New District')
                ->icon('heroicon-o-plus')
                ->outlined()
                ->size('sm'),
        ];
    }

    public function setClassification(string $value): void
    {
        $this->classification = $value;
    }

    public function getDistrictCards()
    {
        return District::query()
            ->when($this->classification !== 'all', fn (Builder $q) => $q->where('location_type', $this->classification))
            ->withCount('branches')
            ->orderBy('location_type')
            ->orderBy('name')
            ->get()
            ->map(function ($district) {
                $district->employees_count = \App\Models\User::where('district_id', $district->id)->count();
                return $district;
            });
    }
}
