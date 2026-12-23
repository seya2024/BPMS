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

    protected function getHeaderActions(): array
    {
        return [
            Action::make('createDistrict')
                ->label('Add New District')
                ->icon('heroicon-o-plus')
                ->color('primary')
                ->outlined()
                ->size('sm')
                ->modalHeading('Add New District')
                ->modalWidth('md')
                ->form([
                    TextInput::make('name')
                        ->label('Name')
                        ->required()
                        ->maxLength(255)
                        ->unique(District::class, 'name')
                        ->rule(['string', 'regex:/^[A-Za-z ]+$/']),
                    Select::make('location_type')
                        ->label('Location Type')
                        ->options([
                            'City' => 'City',
                            'Upcountry' => 'Upcountry',
                        ])
                        ->required()
                        ->native(false),
                ])
                ->action(function (array $data): void {
                    District::create($data);
                    $this->redirect(DistrictResource::getUrl('index'));
                }),
        ];
    }

    protected function getActions(): array
    {
        return array_merge(parent::getActions(), [
            $this->editDistrictAction(),
        ]);
    }

    public function editDistrictAction(): Action
    {
        return Action::make('editDistrict')->icon('heroicon-o-pencil-square')
            ->label('Edit')
            ->modalHeading('Edit District')
            ->modalWidth('md')
            ->fillForm(fn (array $arguments): array => District::query()->whereKey($arguments['record'] ?? null)?->first()?->only(['name','location_type']) ?? [])
            ->form([
                TextInput::make('name')->label('Name')->required()->maxLength(255),
                Select::make('location_type')->label('Classification')->options([
                    'City' => 'City',
                    'Upcountry' => 'Upcountry',
                ])->required()->native(false),
            ])
            ->action(function (array $data, array $arguments): void {
                District::query()->whereKey($arguments['record'] ?? null)->update($data);
            });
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
            ->get()->unique('id')->values()->map(function ($district) {
                $district->employees_count = \App\Models\User::where('district_id', $district->id)->count();
                return $district;
            });
    }
}
