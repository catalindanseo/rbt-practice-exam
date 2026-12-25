<?php

namespace App\Filament\Resources;

use App\Enums\ExamDomain;
use App\Filament\Resources\QuestionResource\Pages;
use App\Models\Question;
use App\Support\StudyGuide;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class QuestionResource extends Resource
{
    protected static ?string $model = Question::class;

    protected static ?string $navigationIcon = 'heroicon-o-question-mark-circle';

    public static function getNavigationBadge(): ?string
    {
        return Question::query()->count();
    }

    public static function getLabel(): ?string
    {
        return 'Questions';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('General Information')
                    ->schema([
                        Forms\Components\Select::make('exam_id')
                            ->label('Exam')
                            ->relationship('exam', 'title')
                            ->searchable(true)
                            ->columnSpanFull()
                            ->required(),

                        Forms\Components\Select::make('domain')
                            ->label('Content area')
                            ->options(ExamDomain::class)
                            ->helperText('Used for the practice by content area and for the score breakdown.'),

                        Forms\Components\Select::make('task')
                            ->label('Task in the outline')
                            ->options(StudyGuide::taskOptions(...))
                            ->searchable()
                            ->helperText('The explanation links to this task in the study guide.'),

                        Forms\Components\Textarea::make('title')
                            ->required()
                            ->label('Question Text')
                            ->columnSpanFull(),

                        Forms\Components\Textarea::make('explanation_correct')->label('Explanation (Correct)'),
                        Forms\Components\Textarea::make('explanation_wrong')->label('Explanation (Wrong)'),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Answers')
                    ->schema([
                        Forms\Components\Repeater::make('answers')
                            ->label('')
                            ->relationship()
                            ->schema([
                                Forms\Components\TextInput::make('title')
                                    ->label('Value')
                                    ->required(),

                                Forms\Components\Toggle::make('is_correct')
                                    ->label('Correct'),
                            ])
                            ->defaultItems(2)
                            ->minItems(1),
                    ])
                    ->columns(1),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('exam.title')
                    ->label('Exam')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('domain')
                    ->label('Content area')
                    ->placeholder('Not set')
                    ->sortable(),

                Tables\Columns\TextColumn::make('task')
                    ->label('Task')
                    ->placeholder('Not set')
                    ->sortable(),

                Tables\Columns\TextColumn::make('title')
                    ->label('Question Text')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('explanation_correct')
                    ->label('Correct Explanation')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('explanation_wrong')
                    ->label('Wrong Explanation')
                    ->searchable()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('domain')
                    ->label('Content area')
                    ->options(ExamDomain::class),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListQuestions::route('/'),
            'create' => Pages\CreateQuestion::route('/create'),
            'edit' => Pages\EditQuestion::route('/{record}/edit'),
        ];
    }
}
