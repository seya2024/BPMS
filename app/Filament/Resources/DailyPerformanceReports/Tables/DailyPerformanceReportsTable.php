<?php

namespace App\Filament\Resources\DailyPerformanceReports\Tables;

use App\Services\DailyPerformanceSubmissionService;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class DailyPerformanceReportsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('business_date')->date()->sortable(),
                TextColumn::make('employee.name')->label('Employee')->searchable()->sortable(),
                TextColumn::make('branch.name')->label('Main Branch')->sortable(),
                TextColumn::make('outlet.name')->label('Outlet / Sub-Branch')->sortable(),
                TextColumn::make('district.name')->label('District')->sortable(),
                TextColumn::make('overall_score')->label('Score %')->sortable(),
                TextColumn::make('status')->badge()->sortable(),
                TextColumn::make('submitted_at')->dateTime()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')->options([
                    'draft' => 'Draft',
                    'pending_supervisor' => 'Pending Supervisor',
                    'pending_district' => 'Pending District',
                    'pending_hq' => 'Pending HQ',
                    'rejected_by_supervisor' => 'Rejected by Supervisor',
                    'rejected_by_district' => 'Rejected by District',
                    'final_approved' => 'Final Approved',
                ]),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make()
                    ->visible(fn ($record) => in_array($record->status, ['draft', 'rejected_by_supervisor', 'rejected_by_district'], true))
                    ->mutateRecordDataUsing(function (array $data, $record): array {
                        $data['items_data'] = $record->items()->get()->map(fn ($item) => [
                            'employee_kpi_assignment_id' => $item->employee_kpi_assignment_id,
                            'target_value' => $item->target_value,
                            'actual_value' => $item->actual_value,
                            'transaction_reference' => $item->transaction_reference,
                            'remarks' => $item->remarks,
                        ])->all();
                        return $data;
                    })
                    ->using(function (Model $record, array $data): Model {
                        $employee = \App\Models\User::findOrFail($data['employee_id'] ?? $record->employee_id);
                        $items = $data['items_data'] ?? $data['items'] ?? [];
                        return DailyPerformanceSubmissionService::submit(
                            $employee,
                            $data['business_date'] ?? $record->business_date,
                            $items,
                            $data['employee_remarks'] ?? null
                        );
                    }),
            ])
            ->defaultSort('business_date', 'desc');
    }
}
