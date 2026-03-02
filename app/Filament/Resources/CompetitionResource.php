<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CompetitionResource\Pages;
use App\Models\Competition;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CompetitionResource extends Resource
{
    protected static ?string $model = Competition::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-gift';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Competition Details')
                    ->schema([
                        TextInput::make('title')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('slug')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),
                        Textarea::make('description')
                            ->required()
                            ->rows(4),
                        TextInput::make('prize_name')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('prize_value')
                            ->required()
                            ->numeric()
                            ->prefix('£'),
                        Select::make('category')
                            ->options([
                                'tech' => 'Tech',
                                'travel' => 'Travel',
                                'cash' => 'Cash',
                                'experience' => 'Experience',
                            ])
                            ->required(),
                    ])->columns(2),
                Section::make('Tickets')
                    ->schema([
                        TextInput::make('ticket_price')
                            ->required()
                            ->numeric()
                            ->prefix('£'),
                        TextInput::make('total_tickets')
                            ->required()
                            ->numeric(),
                        TextInput::make('tickets_sold')
                            ->required()
                            ->numeric()
                            ->default(0),
                    ])->columns(3),
                Section::make('Schedule & Status')
                    ->schema([
                        DateTimePicker::make('draw_date')
                            ->required(),
                        Select::make('status')
                            ->options([
                                'active' => 'Active',
                                'drawn' => 'Drawn',
                                'cancelled' => 'Cancelled',
                            ])
                            ->required()
                            ->default('active'),
                        TextInput::make('image_url')
                            ->maxLength(255)
                            ->nullable(),
                    ])->columns(3),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->searchable()
                    ->sortable()
                    ->limit(30),
                TextColumn::make('prize_value')
                    ->money('GBP')
                    ->sortable(),
                TextColumn::make('category')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'tech' => 'info',
                        'travel' => 'success',
                        'cash' => 'warning',
                        'experience' => 'gray',
                        default => 'gray',
                    }),
                TextColumn::make('tickets_sold')
                    ->label('Sold / Total')
                    ->formatStateUsing(fn ($record) => "{$record->tickets_sold} / {$record->total_tickets}")
                    ->sortable(),
                TextColumn::make('draw_date')
                    ->dateTime('j M Y, g:ia')
                    ->sortable(),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'active' => 'success',
                        'drawn' => 'info',
                        'cancelled' => 'danger',
                        default => 'gray',
                    }),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'active' => 'Active',
                        'drawn' => 'Drawn',
                        'cancelled' => 'Cancelled',
                    ]),
                Tables\Filters\SelectFilter::make('category')
                    ->options([
                        'tech' => 'Tech',
                        'travel' => 'Travel',
                        'cash' => 'Cash',
                        'experience' => 'Experience',
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('draw_date', 'asc');
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCompetitions::route('/'),
            'create' => Pages\CreateCompetition::route('/create'),
            'edit' => Pages\EditCompetition::route('/{record}/edit'),
        ];
    }
}
