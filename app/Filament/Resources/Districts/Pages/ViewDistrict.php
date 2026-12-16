<?php

namespace App\Filament\Resources\Districts\Pages;

use App\Filament\Resources\Districts\DistrictResource;
use App\Models\Branch;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Pages\ViewRecord;

class ViewDistrict extends ViewRecord
{
    protected static string $resource = DistrictResource::class;
    protected string $view = 'filament.resources.districts.pages.view-district';

    public string $viewMode = 'grid';
    protected $queryString = ['viewMode'];

    public function mount(int|string $record): void
    {
        parent::mount($record);
        $this->viewMode = request()->query('viewMode', 'grid') === 'list' ? 'list' : 'grid';
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('back')
                ->label('Back')
                ->icon('heroicon-o-arrow-left')
                ->color('gray')
                ->outlined()
                ->size('sm')
                ->url(DistrictResource::getUrl('index')),
            Action::make('gridView')
                ->label('Grid View')
                ->icon('heroicon-o-squares-2x2')
                ->color($this->viewMode === 'grid' ? 'primary' : 'gray')
                ->outlined()
                ->size('sm')
                ->url(fn () => request()->url() . '?viewMode=grid'),
            Action::make('listView')
                ->label('List View')
                ->icon('heroicon-o-list-bullet')
                ->color($this->viewMode === 'list' ? 'primary' : 'gray')
                ->outlined()
                ->size('sm')
                ->url(fn () => request()->url() . '?viewMode=list'),
            Action::make('addBranch')
                ->label('Add Branch')
                ->icon('heroicon-o-plus')
                ->color('primary')
                ->outlined()
                ->size('sm')
                ->modalHeading('Add Branch to ' . $this->record->name)
                ->form([
                    TextInput::make('code')->label('Code')->required()->maxLength(50),
                    TextInput::make('name')->label('Name')->required()->maxLength(255),
                    Select::make('grade')->label('Branch Grade')->options([
                        'I'=>'I','II'=>'II','III'=>'III','IV'=>'IV','V'=>'V','VI'=>'VI','VIII'=>'VIII',
                    ])->required(),
                    Select::make('bankingType_id')->label('Banking Type')
                        ->options(fn () => \App\Models\BankingType::query()->pluck('name','id')->all())
                        ->searchable()->preload(),
                ])
                ->action(function (array $data): void {
                    Branch::create([
                        'code' => $data['code'],
                        'name' => $data['name'],
                        'grade' => $data['grade'],
                        'bankingType_id' => $data['bankingType_id'] ?? null,
                        'district_id' => $this->record->id,
                        'parent_branch_id' => null,
                    ]);
                    $this->redirect(DistrictResource::getUrl('view', ['record' => $this->record]));
                }),
        ];
    }

    public function getBranchGroups()
    {
        $branches = $this->record->branches()
            ->whereNull('parent_branch_id')
            ->with(['bankingType'])
            ->withCount(['subBranches'])
            ->orderByDesc('bankingType_id')
            ->orderBy('name')
            ->get()
            ->map(function ($branch) {
                $branch->employees_count = \App\Models\User::where('branch_id', $branch->id)->count();
                $branch->banking_type_label = $branch->bankingType?->name ?? 'Unassigned';
                return $branch;
            });

        return $branches->groupBy('banking_type_label')->sortKeys();
    }
}
