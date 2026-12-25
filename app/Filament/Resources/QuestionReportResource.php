<?php

namespace App\Filament\Resources;

use App\Enums\ReportReason;
use App\Filament\Resources\QuestionReportResource\Pages;
use App\Models\QuestionReport;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

/**
 * Problems reported by the visitors. A report is deleted once the question is fixed.
 */
class QuestionReportResource extends Resource
{
    protected static ?string $model = QuestionReport::class;

    protected static ?string $navigationIcon = 'heroicon-o-chat-bubble-left-ellipsis';

    public static function getNavigationBadge(): ?string
    {
        return QuestionReport::query()->count();
    }

    public static function getLabel(): ?string
    {
        return 'Reported questions';
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Date')
                    ->dateTime()
                    ->sortable(),

                Tables\Columns\TextColumn::make('reason')
                    ->badge()
                    ->sortable(),

                Tables\Columns\TextColumn::make('question.title')
                    ->label('Question Text')
                    ->wrap()
                    ->searchable(),

                Tables\Columns\TextColumn::make('details')
                    ->placeholder('None')
                    ->wrap()
                    ->searchable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('reason')
                    ->options(ReportReason::class),
            ])
            ->actions([
                Tables\Actions\Action::make('question')
                    ->label('Edit question')
                    ->icon('heroicon-o-pencil-square')
                    ->url(fn (QuestionReport $report) => QuestionResource::getUrl('edit', ['record' => $report->question_id])),

                Tables\Actions\DeleteAction::make()->label('Fixed')->icon('heroicon-o-check')->color('success'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListQuestionReports::route('/'),
        ];
    }
}
